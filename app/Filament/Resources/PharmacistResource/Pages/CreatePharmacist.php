<?php

namespace App\Filament\Resources\PharmacistResource\Pages;

use App\Filament\Resources\PharmacistResource;
use App\Models\PharmacistAssignment;
use App\Services\PlanAccessService;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreatePharmacist extends CreateRecord
{
    protected static string $resource = PharmacistResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        $org = $user ? app(PlanAccessService::class)->currentOrganization($user) : null;

        $data['organization_id'] = $org?->id;

        return $data;
    }

    protected function afterCreate(): void
    {
        $tenant = Filament::getTenant();
        if (! $tenant) {
            return;
        }

        PharmacistAssignment::firstOrCreate(
            [
                'organization_id' => $tenant->organization_id,
                'pharmacist_id' => $this->record->id,
                'store_id' => $tenant->id,
            ],
            [
                'status' => 'active',
                'appointment_start_date' => now()->toDateString(),
            ]
        );
    }
}
