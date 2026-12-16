<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Organization;
use App\Models\OrganizationMember;
use App\Models\Plan;
use App\Models\Store;
use App\Models\StoreAddress;
use App\Models\Subscription;
use App\Models\User;
use App\Models\UserOnboarding;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class OnboardingService
{
    public function hasCompletedOnboarding(User $user): bool
    {
        return DB::table('stores')
            ->join('organizations', 'stores.organization_id', '=', 'organizations.id')
            ->leftJoin('organization_members', function ($join) use ($user) {
                $join->on('organization_members.organization_id', '=', 'organizations.id')
                    ->where('organization_members.user_id', '=', $user->id)
                    ->where('organization_members.status', '=', 'active');
            })
            ->whereNull('stores.deleted_at')
            ->whereNull('organizations.deleted_at')
            ->where(function ($q) use ($user) {
                $q->where('organizations.owner_user_id', $user->id)
                    ->orWhereNotNull('organization_members.id');
            })
            ->exists();
    }

    public function getOrCreateProgress(User $user): object
    {
        if (Schema::hasTable('user_onboardings')) {
            return UserOnboarding::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'current_step' => 1,
                    'business_type' => 'single',
                    'data' => [
                        'owner_name' => $user->name,
                        'business_phone' => $user->phone,
                        'business_email' => $user->email,
                    ],
                ]
            );
        }

        $cached = Cache::get("onboarding_progress:{$user->id}");
        if (is_array($cached)) {
            return (object) $cached;
        }

        $default = [
            'current_step' => 1,
            'business_type' => 'single',
            'data' => [
                'owner_name' => $user->name,
                'business_phone' => $user->phone,
                'business_email' => $user->email,
            ],
        ];

        Cache::put("onboarding_progress:{$user->id}", $default, now()->addDays(7));

        return (object) $default;
    }

    public function saveProgress(User $user, int $step, string $businessType, array $data): void
    {
        $clampedStep = max(1, min(6, $step));

        if (Schema::hasTable('user_onboardings')) {
            $onboarding = $this->getOrCreateProgress($user);
            $onboarding->update([
                'current_step' => $clampedStep,
                'business_type' => $businessType,
                'data' => $data,
            ]);

            return;
        }

        Cache::put("onboarding_progress:{$user->id}", [
            'current_step' => $clampedStep,
            'business_type' => $businessType,
            'data' => $data,
        ], now()->addDays(7));
    }

    /**
     * @return array{organization: Organization, store: Store}
     */
    public function complete(User $user, string $businessType, array $data): array
    {
        return DB::transaction(function () use ($user, $businessType, $data) {
            $existingOrg = Organization::where('owner_user_id', $user->id)->first();
            $existingStore = $existingOrg
                ? Store::where('organization_id', $existingOrg->id)->first()
                : null;

            if ($existingOrg && $existingStore) {
                if (Schema::hasTable('user_onboardings')) {
                    UserOnboarding::where('user_id', $user->id)->update([
                        'current_step' => 6,
                        'completed_at' => now(),
                    ]);
                } else {
                    Cache::forget("onboarding_progress:{$user->id}");
                }

                return [
                    'organization' => $existingOrg,
                    'store' => $existingStore,
                ];
            }

            $storeName = trim((string) ($data['pharmacy_name'] ?? ''));
            $orgName = $businessType === 'single'
                ? (filled($data['organization_name'] ?? null) ? trim((string) $data['organization_name']) : $storeName)
                : trim((string) ($data['organization_name'] ?? ''));

            $orgSlug = (Str::slug($orgName) ?: 'organization') . '-' . Str::lower(Str::random(4));
            $storeSlug = (Str::slug($storeName) ?: 'pharmacy') . '-' . Str::lower(Str::random(4));

            $organization = Organization::create([
                'owner_user_id' => $user->id,
                'name' => $orgName,
                'slug' => $orgSlug,
                'status' => 'active',
            ]);

            OrganizationMember::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'user_id' => $user->id,
                ],
                [
                    'status' => 'active',
                    'joined_at' => now(),
                ]
            );

            $store = Store::create([
                'organization_id' => $organization->id,
                'name' => $storeName,
                'slug' => $storeSlug,
                'phone' => filled($data['pharmacy_phone'] ?? null) ? trim((string) $data['pharmacy_phone']) : $user->phone,
                'email' => filled($data['pharmacy_email'] ?? null) ? trim((string) $data['pharmacy_email']) : null,
                'status' => 'active',
                'is_primary' => true,
                'created_by' => $user->id,
            ]);

            $address = Address::create([
                'address_line_1' => trim((string) ($data['address_line_1'] ?? '')),
                'city' => trim((string) ($data['city'] ?? '')),
                'district' => trim((string) ($data['district'] ?? '')),
                'state' => trim((string) ($data['state'] ?? '')),
                'postal_code' => trim((string) ($data['postal_code'] ?? '')),
                'country' => 'IN',
            ]);

            StoreAddress::create([
                'store_id' => $store->id,
                'address_id' => $address->id,
                'address_type' => 'primary',
                'is_primary' => true,
            ]);

            $basicPlan = Plan::firstOrCreate(
                ['slug' => 'basic'],
                [
                    'name' => 'Basic',
                    'description' => 'Default starter plan for a single medical store.',
                    'store_limit' => 1,
                    'is_active' => true,
                    'sort_order' => 1,
                ]
            );

            Subscription::firstOrCreate(
                [
                    'organization_id' => $organization->id,
                    'is_current' => true,
                ],
                [
                    'plan_id' => $basicPlan->id,
                    'status' => 'active',
                    'billing_interval' => 'monthly',
                    'store_limit' => $basicPlan->store_limit,
                    'amount' => 0,
                    'currency' => 'INR',
                    'grace_days_snapshot' => 0,
                    'starts_at' => now(),
                    'current_period_start' => now(),
                    'current_period_end' => now()->addMonth(),
                ]
            );

            if (Schema::hasTable('user_onboardings')) {
                UserOnboarding::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'current_step' => 6,
                        'business_type' => $businessType,
                        'data' => $data,
                        'completed_at' => now(),
                    ]
                );
            } else {
                Cache::forget("onboarding_progress:{$user->id}");
            }

            return [
                'organization' => $organization,
                'store' => $store,
            ];
        });
    }
}
