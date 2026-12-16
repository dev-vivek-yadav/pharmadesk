<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6 max-w-4xl">
        <x-filament::section>
            <x-slot name="heading">Storefront Identity &amp; Branding</x-slot>
            <x-slot name="description">Customize your pharmacy's online name, logo, colors, and contact details.</x-slot>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1">Website Name *</label>
                    <input type="text" wire:model.defer="website_name" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('website_name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1">Tagline</label>
                    <input type="text" wire:model.defer="tagline" placeholder="Trusted 24/7 Pharmacy & Wellness" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('tagline') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Theme Style</label>
                    <select wire:model.defer="theme" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm">
                        <option value="modern">Modern Clean</option>
                        <option value="classic">Classic Medical</option>
                        <option value="minimal">Minimalist</option>
                    </select>
                </div>

                <div class="flex items-center gap-6">
                    <div>
                        <label class="block text-sm font-medium mb-1">Primary Color</label>
                        <input type="color" wire:model.defer="primary_color" class="h-10 w-16 rounded-lg border border-gray-300 dark:border-gray-700 cursor-pointer" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Secondary Color</label>
                        <input type="color" wire:model.defer="secondary_color" class="h-10 w-16 rounded-lg border border-gray-300 dark:border-gray-700 cursor-pointer" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Store Logo (PNG / JPG)</label>
                    @if ($existing_logo_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_logo_path) }}" alt="Logo" class="h-12 w-auto mb-2 rounded-lg border p-1 bg-white" />
                    @endif
                    <input type="file" wire:model="logo_upload" accept="image/*" class="w-full text-xs text-gray-500" />
                    @error('logo_upload') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Favicon</label>
                    @if ($existing_favicon_path)
                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing_favicon_path) }}" alt="Favicon" class="h-8 w-8 mb-2 rounded border p-0.5 bg-white" />
                    @endif
                    <input type="file" wire:model="favicon_upload" accept="image/*" class="w-full text-xs text-gray-500" />
                    @error('favicon_upload') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Contact Phone</label>
                    <input type="text" wire:model.defer="contact_phone" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('contact_phone') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">WhatsApp Number</label>
                    <input type="text" wire:model.defer="whatsapp_number" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('whatsapp_number') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1">Contact Email</label>
                    <input type="email" wire:model.defer="contact_email" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('contact_email') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2 flex items-center gap-2 pt-1">
                    <input id="maintenance_mode" type="checkbox" wire:model.defer="maintenance_mode" class="rounded border-gray-300 text-primary-600" />
                    <label for="maintenance_mode" class="text-sm font-medium">Enable Maintenance Mode (temporarily hide storefront)</label>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">SEO &amp; Search Visibility</x-slot>
            <x-slot name="description">Help local patients find your medical store on Google.</x-slot>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1">Meta Title</label>
                    <input type="text" wire:model.defer="meta_title" placeholder="e.g. Bharat Medical Hall | 24/7 Pharmacy in Lucknow" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium mb-1">Meta Description</label>
                    <textarea rows="2" wire:model.defer="meta_description" placeholder="Genuine medicines, prescription fulfillment, and healthcare products..." class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">OpenGraph Share Title</label>
                    <input type="text" wire:model.defer="og_title" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">OpenGraph Description</label>
                    <input type="text" wire:model.defer="og_description" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                </div>

                <div class="flex items-center gap-2">
                    <input id="robots_index" type="checkbox" wire:model.defer="robots_index" class="rounded border-gray-300 text-primary-600" />
                    <label for="robots_index" class="text-sm">Allow Google Indexing</label>
                </div>

                <div class="flex items-center gap-2">
                    <input id="robots_follow" type="checkbox" wire:model.defer="robots_follow" class="rounded border-gray-300 text-primary-600" />
                    <label for="robots_follow" class="text-sm">Allow Link Following</label>
                </div>
            </div>
        </x-filament::section>

        <div>
            <x-filament::button type="submit">
                Save Website &amp; SEO Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
