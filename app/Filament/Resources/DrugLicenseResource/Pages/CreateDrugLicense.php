<?php

namespace App\Filament\Resources\DrugLicenseResource\Pages;

use App\Filament\Resources\DrugLicenseResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateDrugLicense extends CreateRecord
{
    protected static string $resource = DrugLicenseResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();
        $data['organization_id'] = $tenant?->organization_id;
        $data['store_id'] = $tenant?->id;
        $data['created_by'] = Auth::id();

        return $data;
    }
}
