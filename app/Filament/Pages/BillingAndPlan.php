<?php

namespace App\Filament\Pages;

use App\Models\Plan;
use App\Services\PlanAccessService;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class BillingAndPlan extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static ?string $navigationLabel = 'Plan & Subscription';

    protected static string|UnitEnum|null $navigationGroup = 'Billing & Plan';

    protected static ?int $navigationSort = 10;

    protected string $view = 'filament.pages.billing-and-plan';

    public ?string $organizationName = null;
    public string $planName = 'Basic';
    public string $planStatus = 'Active';
    public int $storeCount = 0;
    public int $storeLimit = 1;
    public ?string $periodEnd = null;
    public array $availablePlans = [];

    public function mount(PlanAccessService $planAccess): void
    {
        $user = Auth::user();
        if (! $user) {
            return;
        }

        $org = $planAccess->currentOrganization($user);
        if ($org) {
            $this->organizationName = $org->name;
            $this->storeCount = $planAccess->activeStoreCount($org);
            $this->storeLimit = $planAccess->storeLimit($org);

            $subscription = $planAccess->currentSubscription($org);
            if ($subscription) {
                $this->planName = $subscription->plan?->name ?? 'Basic';
                $this->planStatus = ucfirst((string) $subscription->status);
                $this->periodEnd = $subscription->current_period_end?->format('d M Y');
            }
        }

        $this->availablePlans = Plan::where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'description', 'store_limit'])
            ->toArray();
    }
}
