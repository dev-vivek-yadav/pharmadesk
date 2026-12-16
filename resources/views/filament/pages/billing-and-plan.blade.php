<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Current Subscription</x-slot>
            <x-slot name="description">Your organization's active plan and pharmacy limit.</x-slot>

            <div class="space-y-3 text-sm">
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Organization</span>
                    <span class="font-semibold">{{ $organizationName ?? '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Plan</span>
                    <x-filament::badge color="success">{{ $planName }} ({{ $planStatus }})</x-filament::badge>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-gray-500 dark:text-gray-400">Pharmacies Used</span>
                    <span class="font-semibold">{{ $storeCount }} / {{ $storeLimit }}</span>
                </div>
                @if ($periodEnd)
                    <div class="flex items-center justify-between">
                        <span class="text-gray-500 dark:text-gray-400">Current Period Ends</span>
                        <span class="font-medium">{{ $periodEnd }}</span>
                    </div>
                @endif
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Available Plans</x-slot>
            <x-slot name="description">Upgrade anytime when you expand to multiple pharmacies.</x-slot>

            <div class="space-y-3">
                @foreach ($availablePlans as $plan)
                    <div class="flex items-center justify-between rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                        <div>
                            <div class="font-semibold text-sm">{{ $plan['name'] }}</div>
                            <div class="text-xs text-gray-500 dark:text-gray-400">
                                Up to {{ $plan['store_limit'] }} {{ $plan['store_limit'] === 1 ? 'pharmacy' : 'pharmacies' }}
                            </div>
                        </div>
                        @if (strtolower($plan['name']) === strtolower($planName))
                            <x-filament::badge color="primary">Current</x-filament::badge>
                        @else
                            <x-filament::badge color="gray">Available</x-filament::badge>
                        @endif
                    </div>
                @endforeach
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
