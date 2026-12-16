<?php

namespace App\Filament\Pages;

use App\Models\Store;
use App\Models\WebsiteSeoSetting;
use App\Models\WebsiteSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\WithFileUploads;
use UnitEnum;

class WebsiteSettings extends Page
{
    use WithFileUploads;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGlobeAlt;

    protected static ?string $navigationLabel = 'Website Settings';

    protected static string|UnitEnum|null $navigationGroup = 'Website & Portal';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.website-settings';

    public string $website_name = '';
    public string $tagline = '';
    public string $theme = 'modern';
    public string $primary_color = '#059669';
    public string $secondary_color = '#0f172a';
    public string $contact_phone = '';
    public string $whatsapp_number = '';
    public string $contact_email = '';
    public bool $maintenance_mode = false;

    public ?string $existing_logo_path = null;
    public ?string $existing_favicon_path = null;
    public $logo_upload = null;
    public $favicon_upload = null;

    // SEO Settings
    public string $meta_title = '';
    public string $meta_description = '';
    public string $og_title = '';
    public string $og_description = '';
    public bool $robots_index = true;
    public bool $robots_follow = true;

    protected function getHeaderActions(): array
    {
        $tenant = Filament::getTenant();

        return [
            Action::make('view_website')
                ->label('View Live Website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->url(fn () => $tenant ? route('public.store', $tenant) : '#')
                ->openUrlInNewTab()
                ->visible(fn () => (bool) $tenant),
        ];
    }

    public function mount(): void
    {
        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();
        if (! $tenant) {
            return;
        }

        $settings = WebsiteSetting::firstOrCreate(
            ['store_id' => $tenant->id],
            [
                'website_name' => $tenant->name,
                'theme' => 'modern',
                'primary_color' => '#059669',
                'secondary_color' => '#0f172a',
                'contact_phone' => $tenant->phone,
                'contact_email' => $tenant->email,
                'maintenance_mode' => false,
            ]
        );

        $this->website_name = (string) ($settings->website_name ?? $tenant->name);
        $this->tagline = (string) ($settings->tagline ?? '');
        $this->theme = (string) ($settings->theme ?? 'modern');
        $this->primary_color = (string) ($settings->primary_color ?? '#059669');
        $this->secondary_color = (string) ($settings->secondary_color ?? '#0f172a');
        $this->contact_phone = (string) ($settings->contact_phone ?? '');
        $this->whatsapp_number = (string) ($settings->whatsapp_number ?? '');
        $this->contact_email = (string) ($settings->contact_email ?? '');
        $this->maintenance_mode = (bool) $settings->maintenance_mode;
        $this->existing_logo_path = $settings->logo_path;
        $this->existing_favicon_path = $settings->favicon_path;

        $seo = WebsiteSeoSetting::where('store_id', $tenant->id)
            ->whereNull('website_page_id')
            ->first();

        if ($seo) {
            $this->meta_title = (string) ($seo->meta_title ?? '');
            $this->meta_description = (string) ($seo->meta_description ?? '');
            $this->og_title = (string) ($seo->og_title ?? '');
            $this->og_description = (string) ($seo->og_description ?? '');
            $this->robots_index = (bool) $seo->robots_index;
            $this->robots_follow = (bool) $seo->robots_follow;
        }
    }

    public function save(): void
    {
        $this->validate([
            'website_name' => ['required', 'string', 'min:2', 'max:150'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'theme' => ['required', 'in:modern,classic,minimal'],
            'primary_color' => ['required', 'string', 'max:20'],
            'secondary_color' => ['required', 'string', 'max:20'],
            'contact_phone' => ['nullable', 'string', 'max:20'],
            'whatsapp_number' => ['nullable', 'string', 'max:20'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'maintenance_mode' => ['boolean'],
            'logo_upload' => ['nullable', 'image', 'max:2048'],
            'favicon_upload' => ['nullable', 'image', 'max:1024'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'og_title' => ['nullable', 'string', 'max:160'],
            'og_description' => ['nullable', 'string', 'max:320'],
        ]);

        /** @var Store|null $tenant */
        $tenant = Filament::getTenant();
        if (! $tenant) {
            return;
        }

        $logoPath = $this->existing_logo_path;
        if ($this->logo_upload) {
            $logoPath = $this->logo_upload->store('store-branding', 'public');
            $this->existing_logo_path = $logoPath;
            $this->logo_upload = null;
        }

        $faviconPath = $this->existing_favicon_path;
        if ($this->favicon_upload) {
            $faviconPath = $this->favicon_upload->store('store-branding', 'public');
            $this->existing_favicon_path = $faviconPath;
            $this->favicon_upload = null;
        }

        WebsiteSetting::updateOrCreate(
            ['store_id' => $tenant->id],
            [
                'website_name' => trim($this->website_name),
                'tagline' => filled($this->tagline) ? trim($this->tagline) : null,
                'theme' => $this->theme,
                'primary_color' => trim($this->primary_color),
                'secondary_color' => trim($this->secondary_color),
                'logo_path' => $logoPath,
                'favicon_path' => $faviconPath,
                'contact_phone' => filled($this->contact_phone) ? trim($this->contact_phone) : null,
                'whatsapp_number' => filled($this->whatsapp_number) ? trim($this->whatsapp_number) : null,
                'contact_email' => filled($this->contact_email) ? trim($this->contact_email) : null,
                'maintenance_mode' => $this->maintenance_mode,
            ]
        );

        WebsiteSeoSetting::updateOrCreate(
            [
                'store_id' => $tenant->id,
                'website_page_id' => null,
            ],
            [
                'meta_title' => filled($this->meta_title) ? trim($this->meta_title) : null,
                'meta_description' => filled($this->meta_description) ? trim($this->meta_description) : null,
                'og_title' => filled($this->og_title) ? trim($this->og_title) : null,
                'og_description' => filled($this->og_description) ? trim($this->og_description) : null,
                'robots_index' => $this->robots_index,
                'robots_follow' => $this->robots_follow,
            ]
        );

        Notification::make()
            ->title('Website & SEO settings saved')
            ->success()
            ->send();
    }
}
