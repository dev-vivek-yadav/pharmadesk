<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Store QR Code</x-slot>
            <x-slot name="description">Print this QR code for your pharmacy counter so customers can scan and order on WhatsApp.</x-slot>

            <div class="flex flex-col items-center justify-center py-4 space-y-4">
                <img
                    src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data={{ urlencode($publicUrl) }}"
                    alt="Store QR Code"
                    class="rounded-xl border border-gray-200 p-2 bg-white"
                />
                <div class="text-xs text-gray-500 break-all text-center">
                    {{ $publicUrl }}
                </div>
                <a
                    href="{{ $publicUrl }}"
                    target="_blank"
                    class="inline-flex items-center rounded-lg bg-primary-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-primary-500"
                >
                    Open Public Website &rarr;
                </a>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Custom Domain</x-slot>
            <x-slot name="description">Connect your own domain (e.g. store.yourpharmacy.in).</x-slot>

            <form wire:submit="saveDomain" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Custom Domain</label>
                    <input
                        type="text"
                        wire:model.defer="custom_domain"
                        placeholder="e.g. bharatmedical.in"
                        class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-900 text-sm"
                    />
                    @error('custom_domain') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <x-filament::button type="submit">
                    Save Domain
                </x-filament::button>
            </form>
        </x-filament::section>
    </div>
</x-filament-panels::page>
