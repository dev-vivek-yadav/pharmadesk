<x-filament-widgets::widget>
    <div style="background: #ffffff; border-radius: 1rem; border: 1px solid rgba(15,23,42,0.08); overflow: hidden; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
        {{-- Browser Top Bar --}}
        <div style="background: #f1f5f9; border-bottom: 1px solid #e2e8f0; padding: 0.625rem 1rem; display: flex; align-items: center; justify-content: space-between; gap: 0.75rem;">
            <div style="display: flex; align-items: center; gap: 0.375rem;">
                <span style="width: 10px; height: 10px; border-radius: 9999px; background: #f87171; display: inline-block;"></span>
                <span style="width: 10px; height: 10px; border-radius: 9999px; background: #fbbf24; display: inline-block;"></span>
                <span style="width: 10px; height: 10px; border-radius: 9999px; background: #34d399; display: inline-block;"></span>
            </div>
            <div style="flex: 1; max-width: 28rem; background: #ffffff; border-radius: 0.5rem; padding: 0.25rem 0.75rem; font-size: 0.75rem; font-family: monospace; color: #475569; text-align: center; border: 1px solid #e2e8f0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                https://{{ $previewUrl }}
            </div>
            <span style="font-size: 0.6875rem; font-weight: 700; text-transform: uppercase; color: #047857; background: #ecfdf5; padding: 0.25rem 0.5rem; border-radius: 0.375rem;">
                Live Preview
            </span>
        </div>

        {{-- Storefront Preview Body --}}
        <div style="background: #f8fafc; padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem;">
            <div style="border-radius: 0.875rem; padding: 1.25rem; color: #ffffff; background-color: {{ $primaryColor }};">
                <div style="display: flex; align-items: center; gap: 0.875rem;">
                    <div style="width: 44px; height: 44px; border-radius: 0.75rem; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.125rem; font-weight: 700; flex-shrink: 0;">
                        {{ strtoupper(substr($storeName, 0, 1)) }}
                    </div>
                    <div>
                        <h3 style="font-size: 1.125rem; font-weight: 700; margin: 0;">{{ $storeName }}</h3>
                        <p style="font-size: 0.75rem; color: rgba(255,255,255,0.88); margin: 0.125rem 0 0 0;">{{ $tagline }}</p>
                    </div>
                </div>
                @if ($phone || $whatsapp)
                    <div style="margin-top: 0.875rem; display: flex; flex-wrap: wrap; gap: 0.5rem; font-size: 0.75rem; font-weight: 600;">
                        @if ($phone)
                            <span style="border-radius: 0.5rem; background: #ffffff; color: #0f172a; padding: 0.375rem 0.75rem;">Call: {{ $phone }}</span>
                        @endif
                        @if ($whatsapp)
                            <span style="border-radius: 0.5rem; background: rgba(255,255,255,0.2); color: #ffffff; padding: 0.375rem 0.75rem;">WhatsApp: {{ $whatsapp }}</span>
                        @endif
                    </div>
                @endif
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1rem;">
                <div style="background: #ffffff; border-radius: 0.75rem; padding: 1rem; border: 1px solid #e2e8f0;">
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 0.375rem;">About Our Pharmacy</div>
                    <p style="font-size: 0.8125rem; color: #334155; line-height: 1.5; margin: 0;">{{ $aboutText }}</p>
                </div>

                <div style="background: #ffffff; border-radius: 0.75rem; padding: 1rem; border: 1px solid #e2e8f0;">
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 0.375rem;">UP Govt. Compliance</div>
                    <p style="font-size: 0.8125rem; color: #0f172a; font-weight: 600; margin: 0;">
                        {{ $license ? ($license->license_type . ' • ' . $license->license_number) : 'Drug Licence: Pending Entry' }}
                    </p>
                    <p style="font-size: 0.75rem; color: #64748b; margin: 0.25rem 0 0 0;">
                        Pharmacists: {{ $pharmacists->count() > 0 ? $pharmacists->pluck('full_name')->join(', ') : 'Pending Entry' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
