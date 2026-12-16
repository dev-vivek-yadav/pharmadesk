<?php

namespace App\Filament\Widgets;

use App\Models\DrugLicense;
use App\Models\Store;
use Filament\Facades\Filament;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class ComplianceReminders extends TableWidget
{
    protected static ?string $heading = 'License & Compliance Reminders';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();

        return $table
            ->query(
                DrugLicense::query()
                    ->when($tenant, fn ($q) => $q->where('store_id', $tenant->id))
                    ->when(! $tenant, fn ($q) => $q->whereRaw('1 = 0'))
                    ->whereNotNull('expires_at')
                    ->where('expires_at', '<=', now()->addDays(60))
                    ->orderBy('expires_at')
            )
            ->columns([
                TextColumn::make('license_number')
                    ->label('License Number')
                    ->searchable(),
                TextColumn::make('license_holder_name')
                    ->label('Holder'),
                TextColumn::make('expires_at')
                    ->label('Expires On')
                    ->date('d M Y')
                    ->color(fn ($record) => $record->expires_at && $record->expires_at->isPast() ? 'danger' : 'warning'),
                TextColumn::make('status')
                    ->badge(),
            ])
            ->paginated(false)
            ->emptyStateHeading('All licenses are up to date')
            ->emptyStateDescription('No drug licenses expiring in the next 60 days.');
    }
}
