<?php

namespace App\Services;

use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StoreWebsiteSetupService
{
    public function getActiveMedicalStore($user): mixed
    {
        if (class_exists(Filament::class) && ($tenant = Filament::getTenant())) {
            return $tenant;
        }

        if (method_exists($user, 'activeStore')) {
            return $user->activeStore;
        }

        // Fallback: first store linked via organization owned by or assigned to user
        return DB::table('stores')
            ->join('organizations', 'stores.organization_id', '=', 'organizations.id')
            ->whereNull('stores.deleted_at')
            ->where('organizations.owner_user_id', $user->id)
            ->orderByDesc('stores.is_primary')
            ->orderBy('stores.id')
            ->select('stores.*')
            ->first();
    }

    protected function draftCacheKey(int $userId, int $storeId): string
    {
        return "medical_store_website_setup:{$userId}:{$storeId}";
    }

    public function loadDraftForStore($store): array
    {
        $userId = (int) auth()->id();
        $storeId = (int) $store->id;

        $cached = Cache::get($this->draftCacheKey($userId, $storeId), []);
        $settings = DB::table('website_settings')->where('store_id', $storeId)->first();
        $subdomain = DB::table('store_domains')
            ->where('store_id', $storeId)
            ->where('type', 'subdomain')
            ->whereNull('deleted_at')
            ->first();
        $qr = DB::table('qr_codes')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->first();
        $license = DB::table('drug_licenses')
            ->where('store_id', $storeId)
            ->whereNull('deleted_at')
            ->orderByDesc('id')
            ->first();
        $pharmacists = DB::table('pharmacists')
            ->where('organization_id', $store->organization_id)
            ->whereNull('deleted_at')
            ->orderBy('id')
            ->get()
            ->map(fn ($p) => [
                'name' => $p->full_name ?? '',
                'reg_no' => $p->registration_number ?? '',
                'council' => $p->registration_council ?? 'Uttar Pradesh State Pharmacy Council',
                'valid_until' => $p->registration_valid_until ?? '',
                'phone' => $p->phone ?? '',
            ])
            ->values()
            ->all();

        if (empty($pharmacists)) {
            $pharmacists = [[
                'name' => '',
                'reg_no' => '',
                'council' => 'Uttar Pradesh State Pharmacy Council',
                'valid_until' => '',
                'phone' => '',
            ]];
        }

        $config = $settings && $settings->configuration
            ? (json_decode($settings->configuration, true) ?: [])
            : [];

        return array_merge([
            'step' => 1,
            'website_name' => $settings->website_name ?? $store->name ?? '',
            'tagline' => $settings->tagline ?? '',
            'logo_path' => $settings->logo_path ?? null,
            'contact_phone' => $settings->contact_phone ?? $store->phone ?? '',
            'whatsapp_number' => $settings->whatsapp_number ?? '',
            'contact_email' => $settings->contact_email ?? $store->email ?? '',
            'license_type' => $license->license_type ?? 'Form 20 & 21 (Retail)',
            'license_number' => $license->license_number ?? '',
            'license_holder_name' => $license->license_holder_name ?? '',
            'issuing_authority' => $license->issuing_authority ?? 'Food Safety & Drug Administration (FSDA), Uttar Pradesh',
            'license_issued_at' => $license->issued_at ?? '',
            'license_expires_at' => $license->expires_at ?? '',
            'pharmacists' => $pharmacists,
            'subdomain_slug' => $subdomain ? explode('.', $subdomain->domain)[0] : ($store->slug ?? ''),
            'enable_counter_qr' => (bool) ($qr?->id),
            'qr_label' => $qr->name ?? '',
        ], $config, $cached);
    }

    public function saveDraft($user, int $step, array $payload): void
    {
        $store = $this->getActiveMedicalStore($user);
        if (! $store) {
            return;
        }

        Cache::put(
            $this->draftCacheKey((int) $user->id, (int) $store->id),
            array_merge($payload, ['step' => $step]),
            now()->addDays(14)
        );
    }

    public function storeLogoUpload($store, UploadedFile $file): string
    {
        return $file->store("medical-stores/{$store->id}/branding", 'public');
    }

    public function saveAndPublish($user, array $payload, bool $publishImmediately): array
    {
        $store = $this->getActiveMedicalStore($user);
        if (! $store) {
            throw new \RuntimeException('Active medical store not found.');
        }

        $storeId = (int) $store->id;
        $now = now();
        $slug = Str::slug((string) ($payload['subdomain_slug'] ?? $store->slug ?? 'medical-store')) ?: 'medical-store';
        $baseDomain = (string) ($payload['base_domain'] ?? 'aushadhisaas.com');
        $fullSubdomain = "{$slug}.{$baseDomain}";
        $websiteStatus = $publishImmediately ? 'published' : 'draft';

        return DB::transaction(function () use ($user, $store, $storeId, $now, $payload, $slug, $fullSubdomain, $websiteStatus, $publishImmediately) {
            // 0. UP Govt Compliance: drug_licenses & pharmacists
            if (! empty($payload['license_number'])) {
                $existingLicense = DB::table('drug_licenses')
                    ->where('store_id', $storeId)
                    ->whereNull('deleted_at')
                    ->orderByDesc('id')
                    ->first();

                $licenseData = [
                    'organization_id' => $store->organization_id,
                    'store_id' => $storeId,
                    'license_number' => $payload['license_number'],
                    'license_type' => $payload['license_type'] ?: 'Form 20 & 21 (Retail)',
                    'license_holder_name' => $payload['license_holder_name'] ?: ($payload['website_name'] ?? 'Store Owner'),
                    'issuing_authority' => $payload['issuing_authority'] ?: 'Food Safety & Drug Administration (FSDA), Uttar Pradesh',
                    'issued_at' => ! empty($payload['license_issued_at']) ? $payload['license_issued_at'] : null,
                    'expires_at' => ! empty($payload['license_expires_at']) ? $payload['license_expires_at'] : null,
                    'status' => 'active',
                    'updated_at' => $now,
                ];

                if ($existingLicense) {
                    DB::table('drug_licenses')->where('id', $existingLicense->id)->update($licenseData);
                } else {
                    DB::table('drug_licenses')->insert(array_merge($licenseData, [
                        'created_by' => $user->id,
                        'created_at' => $now,
                    ]));
                }
            }

            $pharmacistsList = $payload['pharmacists'] ?? [];
            foreach ($pharmacistsList as $p) {
                $pName = trim((string) ($p['name'] ?? ''));
                $pReg = trim((string) ($p['reg_no'] ?? ''));
                if ($pName === '' || $pReg === '') {
                    continue;
                }

                $existingPharmacist = DB::table('pharmacists')
                    ->where('organization_id', $store->organization_id)
                    ->where('registration_number', $pReg)
                    ->whereNull('deleted_at')
                    ->first();

                $pharmacistData = [
                    'organization_id' => $store->organization_id,
                    'full_name' => $pName,
                    'registration_number' => $pReg,
                    'registration_council' => ! empty($p['council']) ? $p['council'] : 'Uttar Pradesh State Pharmacy Council',
                    'registration_valid_until' => ! empty($p['valid_until']) ? $p['valid_until'] : null,
                    'phone' => ! empty($p['phone']) ? $p['phone'] : null,
                    'status' => 'active',
                    'updated_at' => $now,
                ];

                if ($existingPharmacist) {
                    DB::table('pharmacists')->where('id', $existingPharmacist->id)->update($pharmacistData);
                } else {
                    DB::table('pharmacists')->insert(array_merge($pharmacistData, [
                        'created_at' => $now,
                    ]));
                }
            }

            $configuration = [
                'about_text' => $payload['about_text'] ?? '',
                'services_text' => $payload['services_text'] ?? '',
                'opening_hours' => $payload['opening_hours'] ?? '',
                'show_license_section' => (bool) ($payload['show_license_section'] ?? true),
                'show_pharmacist_section' => (bool) ($payload['show_pharmacist_section'] ?? true),
                'show_weekly_stock_section' => (bool) ($payload['show_weekly_stock_section'] ?? true),
            ];

            // 1. website_settings
            $existingSettings = DB::table('website_settings')->where('store_id', $storeId)->first();
            $settingsData = [
                'website_name' => $payload['website_name'],
                'tagline' => $payload['tagline'] ?: null,
                'logo_path' => $payload['logo_path'] ?: null,
                'theme' => $payload['theme'] ?? 'medical-clean',
                'primary_color' => $payload['primary_color'] ?? '#059669',
                'contact_phone' => $payload['contact_phone'] ?: null,
                'whatsapp_number' => $payload['whatsapp_number'] ?: null,
                'contact_email' => $payload['contact_email'] ?: null,
                'status' => $websiteStatus,
                'configuration' => json_encode($configuration),
                'updated_at' => $now,
            ];

            if ($existingSettings) {
                DB::table('website_settings')->where('id', $existingSettings->id)->update($settingsData);
            } else {
                DB::table('website_settings')->insert(array_merge($settingsData, [
                    'store_id' => $storeId,
                    'created_at' => $now,
                ]));
            }

            // 2. store_domains (subdomain)
            $existingDomain = DB::table('store_domains')
                ->where('store_id', $storeId)
                ->where('type', 'subdomain')
                ->whereNull('deleted_at')
                ->first();

            if ($existingDomain) {
                DB::table('store_domains')->where('id', $existingDomain->id)->update([
                    'domain' => $fullSubdomain,
                    'status' => $publishImmediately ? 'active' : 'verified',
                    'is_verified' => true,
                    'is_primary' => true,
                    'updated_at' => $now,
                ]);
            } else {
                DB::table('store_domains')->insert([
                    'store_id' => $storeId,
                    'domain' => $fullSubdomain,
                    'type' => 'subdomain',
                    'status' => $publishImmediately ? 'active' : 'verified',
                    'is_primary' => true,
                    'is_verified' => true,
                    'verified_at' => $now,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 3. website_pages (home page)
            $homePage = DB::table('website_pages')
                ->where('store_id', $storeId)
                ->where('slug', 'home')
                ->whereNull('deleted_at')
                ->first();

            $pageContent = json_encode($configuration + [
                'website_name' => $payload['website_name'],
                'tagline' => $payload['tagline'] ?: null,
                'logo_path' => $payload['logo_path'] ?: null,
            ]);

            if ($homePage) {
                $pageId = $homePage->id;
                DB::table('website_pages')->where('id', $pageId)->update([
                    'title' => $payload['website_name'],
                    'content' => $pageContent,
                    'status' => $publishImmediately ? 'published' : 'draft',
                    'is_homepage' => true,
                    'updated_at' => $now,
                ]);
            } else {
                $pageId = DB::table('website_pages')->insertGetId([
                    'store_id' => $storeId,
                    'title' => $payload['website_name'],
                    'slug' => 'home',
                    'page_type' => 'home',
                    'content' => $pageContent,
                    'status' => $publishImmediately ? 'published' : 'draft',
                    'is_homepage' => true,
                    'sort_order' => 1,
                    'created_by' => $user->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 4. website_seo_settings
            $existingSeo = DB::table('website_seo_settings')
                ->where('store_id', $storeId)
                ->where('website_page_id', $pageId)
                ->first();

            $seoData = [
                'meta_title' => $payload['meta_title'],
                'meta_description' => $payload['meta_description'] ?: null,
                'canonical_url' => "https://{$fullSubdomain}/",
                'robots_index' => (bool) ($payload['robots_index'] ?? true),
                'robots_follow' => true,
                'updated_at' => $now,
            ];

            if ($existingSeo) {
                DB::table('website_seo_settings')->where('id', $existingSeo->id)->update($seoData);
            } else {
                DB::table('website_seo_settings')->insert(array_merge($seoData, [
                    'store_id' => $storeId,
                    'website_page_id' => $pageId,
                    'created_at' => $now,
                ]));
            }

            // 5. qr_codes (optional)
            if (! empty($payload['enable_counter_qr'])) {
                $existingQr = DB::table('qr_codes')
                    ->where('store_id', $storeId)
                    ->whereNull('deleted_at')
                    ->first();

                $destinationUrl = "https://{$fullSubdomain}/";
                if ($existingQr) {
                    DB::table('qr_codes')->where('id', $existingQr->id)->update([
                        'name' => $payload['qr_label'] ?: ($payload['website_name'] . ' Counter QR'),
                        'destination_url' => $destinationUrl,
                        'status' => 'active',
                        'updated_at' => $now,
                    ]);
                } else {
                    DB::table('qr_codes')->insert([
                        'store_id' => $storeId,
                        'name' => $payload['qr_label'] ?: ($payload['website_name'] . ' Counter QR'),
                        'code_identifier' => 'qr-' . $storeId . '-' . Str::lower(Str::random(8)),
                        'destination_url' => $destinationUrl,
                        'status' => 'active',
                        'scan_count' => 0,
                        'created_by' => $user->id,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }

            // 6. website_publications snapshot when published
            if ($publishImmediately) {
                $nextVersion = ((int) DB::table('website_publications')->where('store_id', $storeId)->max('version_number')) + 1;
                DB::table('website_publications')->insert([
                    'store_id' => $storeId,
                    'version_number' => $nextVersion,
                    'snapshot' => $pageContent,
                    'status' => 'published',
                    'published_by' => $user->id,
                    'published_at' => $now,
                    'created_at' => $now,
                ]);
            }

            Cache::forget($this->draftCacheKey((int) $user->id, $storeId));

            return [
                'published' => $publishImmediately,
                'url' => "https://{$fullSubdomain}",
            ];
        });
    }
}
