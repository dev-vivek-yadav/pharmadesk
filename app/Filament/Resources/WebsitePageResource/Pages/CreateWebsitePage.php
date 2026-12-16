<?php

namespace App\Filament\Resources\WebsitePageResource\Pages;

use App\Filament\Resources\WebsitePageResource;
use Filament\Facades\Filament;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateWebsitePage extends CreateRecord
{
    protected static string $resource = WebsitePageResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $tenant = Filament::getTenant();
        $data['store_id'] = $tenant?->id;
        $data['created_by'] = Auth::id();

        return $data;
    }
}
