<x-filament-panels::page>
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Recent Activity</x-slot>
            <x-slot name="description">Actions performed on your pharmacy account.</x-slot>

            <div class="space-y-3 text-sm">
                @forelse ($logs as $log)
                    <div class="flex items-start justify-between border-b border-gray-100 pb-2 dark:border-gray-800">
                        <div>
                            <div class="font-semibold">{{ $log['action'] ?? 'Activity' }}</div>
                            @if (! empty($log['description']))
                                <div class="text-xs text-gray-500">{{ $log['description'] }}</div>
                            @endif
                        </div>
                        <div class="text-xs text-gray-400">
                            {{ isset($log['created_at']) ? \Carbon\Carbon::parse($log['created_at'])->diffForHumans() : '' }}
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500">No recent activity recorded yet.</p>
                @endforelse
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Active &amp; Recent Sessions</x-slot>
            <x-slot name="description">Devices used to sign in to your account.</x-slot>

            <div class="space-y-3 text-sm">
                @forelse ($sessions as $session)
                    <div class="rounded-lg border border-gray-200 p-3 dark:border-gray-700">
                        <div class="font-semibold text-xs">IP: {{ $session['ip_address'] ?? 'Unknown' }}</div>
                        <div class="text-xs text-gray-500 truncate mt-0.5">{{ $session['user_agent'] ?? 'Browser' }}</div>
                    </div>
                @empty
                    <p class="text-xs text-gray-500">Current session active.</p>
                @endforelse
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
