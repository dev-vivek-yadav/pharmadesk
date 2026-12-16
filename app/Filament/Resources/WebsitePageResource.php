<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebsitePageResource\Pages;
use App\Models\WebsitePage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use UnitEnum;

class WebsitePageResource extends Resource
{
    protected static ?string $model = WebsitePage::class;

    protected static ?string $tenantOwnershipRelationshipName = 'store';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Website Pages';

    protected static string|UnitEnum|null $navigationGroup = 'Website & Portal';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')
                ->label('Page Title')
                ->required()
                ->maxLength(150)
                ->live(onBlur: true)
                ->afterStateUpdated(fn ($state, callable $set, ?WebsitePage $record) => $record ? null : $set('slug', Str::slug((string) $state))),

            TextInput::make('slug')
                ->required()
                ->maxLength(160),

            Select::make('page_type')
                ->label('Page Type')
                ->options([
                    'home' => 'Home Section',
                    'about' => 'About Us',
                    'services' => 'Services / Home Delivery',
                    'contact' => 'Contact & Timings',
                    'custom' => 'Custom Page',
                ])
                ->default('about')
                ->required(),

            Select::make('status')
                ->options([
                    'draft' => 'Draft',
                    'published' => 'Published',
                ])
                ->default('published')
                ->required(),

            TextInput::make('content.heading')
                ->label('Section Heading')
                ->maxLength(200)
                ->columnSpanFull(),

            RichEditor::make('content.body')
                ->label('Page Content')
                ->columnSpanFull(),

            TextInput::make('sort_order')
                ->label('Display Order')
                ->numeric()
                ->default(1),

            Toggle::make('is_homepage')
                ->label('Show on Homepage')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('page_type')
                    ->label('Type')
                    ->badge(),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'published' ? 'success' : 'gray'),
                IconColumn::make('is_homepage')
                    ->label('Homepage')
                    ->boolean(),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWebsitePages::route('/'),
            'create' => Pages\CreateWebsitePage::route('/create'),
            'edit' => Pages\EditWebsitePage::route('/{record}/edit'),
        ];
    }
}
