<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6 max-w-2xl">
        <x-filament::section>
            <x-slot name="heading">Organization Details</x-slot>
            <x-slot name="description">Manage your pharmacy business or chain identity.</x-slot>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Business / Organization Name *</label>
                    <input type="text" wire:model.defer="name" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Legal / Registered Name (Optional)</label>
                    <input type="text" wire:model.defer="legal_name" placeholder="As per GST / Drug License" class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm" />
                    @error('legal_name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Organization Slug</label>
                    <input type="text" value="{{ $org_slug }}" disabled class="w-full rounded-lg border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-800 text-sm text-gray-500" />
                </div>
            </div>
        </x-filament::section>

        <div>
            <x-filament::button type="submit">
                Save Business Profile
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
