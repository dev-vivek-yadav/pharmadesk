<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DrugLicenseResource\Pages;
use App\Models\DrugLicense;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DrugLicenseResource extends Resource
{
    protected static ?string $model = DrugLicense::class;

    protected static ?string $tenantOwnershipRelationshipName = 'store';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?string $navigationLabel = 'Drug Licenses';

    protected static string|UnitEnum|null $navigationGroup = 'Store Management';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('license_number')
                ->label('License Number')
                ->required()
                ->maxLength(100),

            Select::make('license_type')
                ->options([
                    'retail_20_21' => 'Retail (Form 20 / 21)',
                    'wholesale_20b_21b' => 'Wholesale (Form 20B / 21B)',
                    'restricted_20a_21a' => 'Restricted (Form 20A / 21A)',
                ])
                ->default('retail_20_21')
                ->required(),

            TextInput::make('license_holder_name')
                ->label('License Holder Name')
                ->required()
                ->maxLength(150),

            TextInput::make('issuing_authority')
                ->label('Issuing Authority')
                ->maxLength(150),

            DatePicker::make('issued_at')
                ->label('Issued Date'),

            DatePicker::make('expires_at')
                ->label('Expiry Date'),

            Select::make('status')
                ->options([
                    'active' => 'Active',
                    'pending_review' => 'Pending Review',
                    'expired' => 'Expired',
                ])
                ->default('active')
                ->required(),

            Textarea::make('remarks')
                ->columnSpanFull()
                ->rows(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('license_number')
                    ->label('License No.')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('license_holder_name')
                    ->label('Holder')
                    ->searchable(),
                TextColumn::make('license_type')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'expired' => 'danger',
                        default => 'warning',
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrugLicenses::route('/'),
            'create' => Pages\CreateDrugLicense::route('/create'),
            'edit' => Pages\EditDrugLicense::route('/{record}/edit'),
        ];
    }
}
