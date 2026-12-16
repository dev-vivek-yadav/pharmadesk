<?php

namespace App\Filament\Widgets;

use App\Models\Store;
use App\Services\PlanAccessService;
use Filament\Facades\Filament;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StoreOverviewStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $user = Auth::user();
        if (! $user) {
            return [];
        }

        $planAccess = app(PlanAccessService::class);
        $org = $planAccess->currentOrganization($user);

        if (! $org) {
            return [];
        }

        $subscription = $planAccess->currentSubscription($org);
        $storeCount = $planAccess->activeStoreCount($org);
        $storeLimit = $planAccess->storeLimit($org);
        $planName = $subscription?->plan?->name ?? 'Basic';
        $planStatus = ucfirst((string) ($subscription?->status ?? 'active'));

        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();

        $stats = [
            Stat::make('Organization & Plan', "{$org->name}")
                ->description("Plan: {$planName} ({$planStatus}) • {$storeCount}/{$storeLimit} Stores")
                ->color('primary'),
        ];

        if ($tenant) {
            $licenseCount = $tenant->drug_licenses()->count();
            $pharmacistCount = $tenant->pharmacist_assignments()->where('status', 'active')->count();

            $stats[] = Stat::make('Selected Pharmacy', $tenant->name)
                ->description('Status: ' . ucfirst((string) $tenant->status))
                ->color('success');

            $stats[] = Stat::make('Store Compliance', "{$licenseCount} Licenses • {$pharmacistCount} Pharmacists")
                ->description('Active compliance records for this store')
                ->color($licenseCount > 0 ? 'success' : 'warning');
        }

        return $stats;
    }
}
