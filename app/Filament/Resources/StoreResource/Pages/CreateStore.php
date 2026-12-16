<?php

namespace App\Filament\Resources\StoreResource\Pages;

use App\Filament\Resources\StoreResource;
use App\Services\PlanAccessService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStore extends CreateRecord
{
    protected static string $resource = StoreResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = Auth::user();
        $org = $user ? app(PlanAccessService::class)->currentOrganization($user) : null;

        $data['organization_id'] = $org?->id;
        $data['created_by'] = $user?->id;

        return $data;
    }
}
