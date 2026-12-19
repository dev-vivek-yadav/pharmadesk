<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class WebsiteSetup extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRocketLaunch;

    protected static ?string $navigationLabel = 'Website Setup';

    protected static string|UnitEnum|null $navigationGroup = 'Website & Portal';

    protected static ?int $navigationSort = 0;

    protected string $view = 'filament.pages.website-setup';
}
