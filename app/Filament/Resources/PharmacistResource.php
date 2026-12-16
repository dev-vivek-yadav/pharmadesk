<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PharmacistResource\Pages;
use App\Models\Pharmacist;
use App\Services\PlanAccessService;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class PharmacistResource extends Resource
{
    protected static ?string $model = Pharmacist::class;

    protected static bool $isScopedToTenant = false;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Pharmacists';

    protected static string|UnitEnum|null $navigationGroup = 'Compliance & Staff';

    protected static ?int $navigationSort = 1;

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $org = $user ? app(PlanAccessService::class)->currentOrganization($user) : null;

        return parent::getEloquentQuery()
            ->when($org, fn (Builder $q) => $q->where('organization_id', $org->id))
            ->when(! $org, fn (Builder $q) => $q->whereRaw('1 = 0'));
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('full_name')
                ->label('Full Name')
                ->required()
                ->maxLength(150),

            TextInput::make('registration_number')
                ->label('Registration Number')
                ->required()
                ->maxLength(100),

            TextInput::make('registration_council')
                ->label('State Pharmacy Council')
                ->placeholder('e.g. UP Pharmacy Council')
                ->maxLength(150),

            DatePicker::make('registration_valid_until')
                ->label('Valid Until'),

            TextInput::make('phone')
                ->label('Phone')
                ->tel()
                ->maxLength(20),

            TextInput::make('email')
                ->email()
                ->maxLength(150),

            Select::make('status')
                ->options([
                    'active' => 'Active',
                    'inactive' => 'Inactive',
                ])
                ->default('active')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('registration_number')
                    ->label('Reg. No.')
                    ->searchable(),
                TextColumn::make('registration_council')
                    ->label('Council')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('registration_valid_until')
                    ->label('Valid Until')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('phone')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'active' ? 'success' : 'gray'),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPharmacists::route('/'),
            'create' => Pages\CreatePharmacist::route('/create'),
            'edit' => Pages\EditPharmacist::route('/{record}/edit'),
        ];
    }
}
