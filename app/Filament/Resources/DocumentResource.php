<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DocumentResource\Pages;
use App\Models\Document;
use App\Models\DocumentType;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class DocumentResource extends Resource
{
    protected static ?string $model = Document::class;

    protected static ?string $tenantOwnershipRelationshipName = 'store';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static ?string $navigationLabel = 'Documents';

    protected static string|UnitEnum|null $navigationGroup = 'Compliance & Staff';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('document_type_id')
                ->label('Document Type')
                ->options(fn () => DocumentType::where('is_active', true)->pluck('name', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('original_name')
                ->label('Document Title')
                ->placeholder('e.g. Form 20 Drug License 2026')
                ->required()
                ->maxLength(255),

            FileUpload::make('storage_path')
                ->label('Upload File (PDF / Image)')
                ->disk('public')
                ->directory('store-documents')
                ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                ->maxSize(5120)
                ->required()
                ->columnSpanFull(),

            DatePicker::make('issued_at')
                ->label('Issued Date'),

            DatePicker::make('expires_at')
                ->label('Expiry Date'),

            Select::make('status')
                ->options([
                    'pending' => 'Pending Review',
                    'verified' => 'Verified',
                    'rejected' => 'Rejected',
                ])
                ->default('pending')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('original_name')
                    ->label('Document')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('document_type.name')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('expires_at')
                    ->label('Expires')
                    ->date('d M Y')
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'warning',
                    }),
                TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDocuments::route('/'),
            'create' => Pages\CreateDocument::route('/create'),
            'edit' => Pages\EditDocument::route('/{record}/edit'),
        ];
    }
}
