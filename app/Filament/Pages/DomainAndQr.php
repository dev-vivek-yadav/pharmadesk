<?php

namespace App\Filament\Pages;

use App\Models\Store;
use App\Models\StoreDomain;
use BackedEnum;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class DomainAndQr extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQrCode;

    protected static ?string $navigationLabel = 'Domain & QR Code';

    protected static string|UnitEnum|null $navigationGroup = 'Website & Portal';

    protected static ?int $navigationSort = 2;

    protected string $view = 'filament.pages.domain-and-qr';

    public string $publicUrl = '';
    public string $custom_domain = '';

    public function mount(): void
    {
        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();
        if (! $tenant) {
            return;
        }

        $this->publicUrl = route('public.store', $tenant);

        $domain = StoreDomain::where('store_id', $tenant->id)
            ->where('type', 'custom')
            ->first();

        $this->custom_domain = (string) ($domain?->domain ?? '');
    }

    public function saveDomain(): void
    {
        $this->validate([
            'custom_domain' => ['nullable', 'string', 'max:190'],
        ]);

        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();
        if (! $tenant) {
            return;
        }

        $cleanDomain = strtolower(trim($this->custom_domain));

        if ($cleanDomain === '') {
            StoreDomain::where('store_id', $tenant->id)
                ->where('type', 'custom')
                ->delete();
        } else {
            StoreDomain::updateOrCreate(
                [
                    'store_id' => $tenant->id,
                    'type' => 'custom',
                ],
                [
                    'domain' => $cleanDomain,
                    'is_primary' => false,
                ]
            );
        }

        Notification::make()
            ->title('Domain settings updated')
            ->success()
            ->send();
    }
}
