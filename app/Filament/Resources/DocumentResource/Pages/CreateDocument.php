<?php

namespace App\Filament\Resources\DocumentResource\Pages;

use App\Filament\Resources\DocumentResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateDocument extends CreateRecord
{
    protected static string $resource = DocumentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();
        $data['organization_id'] = $tenant?->organization_id;
        $data['store_id'] = $tenant?->id;
        $data['storage_disk'] = 'public';
        $data['uploaded_by'] = Auth::id();
        $data['version_number'] = 1;

        return $data;
    }
}
