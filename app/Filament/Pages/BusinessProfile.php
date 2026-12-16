<?php

namespace App\Filament\Pages;

use App\Services\PlanAccessService;
use BackedEnum;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class BusinessProfile extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static ?string $navigationLabel = 'Business Profile';

    protected static string|UnitEnum|null $navigationGroup = 'Store Management';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.business-profile';

    public string $name = '';
    public string $legal_name = '';
    public string $org_slug = '';

    public function mount(PlanAccessService $planAccess): void
    {
        $user = Auth::user();
        $org = $user ? $planAccess->currentOrganization($user) : null;

        if (! $org) {
            return;
        }

        $this->name = (string) $org->name;
        $this->legal_name = (string) ($org->legal_name ?? '');
        $this->org_slug = (string) $org->slug;
    }

    public function save(PlanAccessService $planAccess): void
    {
        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:150'],
            'legal_name' => ['nullable', 'string', 'max:180'],
        ]);

        $user = Auth::user();
        $org = $user ? $planAccess->currentOrganization($user) : null;

        if (! $org) {
            return;
        }

        $org->update([
            'name' => trim($this->name),
            'legal_name' => filled($this->legal_name) ? trim($this->legal_name) : null,
        ]);

        Notification::make()
            ->title('Business profile updated')
            ->success()
            ->send();
    }
}
