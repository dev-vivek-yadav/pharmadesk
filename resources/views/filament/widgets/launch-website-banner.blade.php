<x-filament-widgets::widget>
    @if (! $isPublished)
        {{-- STATE A: PRE-LAUNCH --}}
        <div style="border-radius: 1rem; background: linear-gradient(135deg, #047857 0%, #059669 55%, #0d9488 100%); padding: 1.75rem; color: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
            <div style="display: flex; flex-wrap: wrap; align-items: flex-start; justify-content: space-between; gap: 1.5rem;">
                <div style="flex: 1 1 340px; max-width: 44rem;">
                    <div style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 9999px; background: rgba(255,255,255,0.16); padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">
                        <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background: #fcd34d;"></span>
                        <span>Pre-Launch &bull; Store Status: {{ ucfirst($storeStatus) }}</span>
                    </div>

                    <h2 style="font-size: 1.5rem; font-weight: 700; line-height: 1.25; margin: 0 0 0.5rem 0; color: #ffffff;">
                        Launch Your Medical Store Website
                    </h2>
                    <p style="font-size: 0.9375rem; line-height: 1.5; color: rgba(236, 253, 245, 0.92); margin: 0 0 1.25rem 0;">
                        Complete the 3-step readiness checklist below to publish {{ $storeName }} online with UP Govt. compliance.
                    </p>

                    {{-- 3-Step Checklist --}}
                    <div style="display: flex; flex-direction: column; gap: 0.5rem; margin-bottom: 1.25rem; font-size: 0.875rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 9999px; background: {{ $hasBranding ? '#bef264' : 'rgba(255,255,255,0.2)' }}; color: {{ $hasBranding ? '#064e3b' : '#ffffff' }}; font-size: 0.75rem; font-weight: 700;">
                                {{ $hasBranding ? '✓' : '1' }}
                            </span>
                            <span>Store details &amp; branding</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 9999px; background: {{ $hasLicense ? '#bef264' : 'rgba(255,255,255,0.2)' }}; color: {{ $hasLicense ? '#064e3b' : '#ffffff' }}; font-size: 0.75rem; font-weight: 700;">
                                {{ $hasLicense ? '✓' : '2' }}
                            </span>
                            <span>Drug licence / basic compliance check</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span style="display: inline-flex; align-items: center; justify-content: center; width: 20px; height: 20px; border-radius: 9999px; background: {{ $hasDomain ? '#bef264' : 'rgba(255,255,255,0.2)' }}; color: {{ $hasDomain ? '#064e3b' : '#ffffff' }}; font-size: 0.75rem; font-weight: 700;">
                                {{ $hasDomain ? '✓' : '3' }}
                            </span>
                            <span>Domain / Subdomain ready</span>
                        </div>
                    </div>

                    <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                        <a href="{{ $setupUrl }}"
                           style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 0.75rem; background: #ffffff; padding: 0.625rem 1.25rem; font-size: 0.875rem; font-weight: 700; color: #047857; text-decoration: none; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                            <span>Setup Website / Publish Now</span>
                            <svg style="width: 16px; height: 16px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Compact Side Card --}}
                <div style="flex: 0 1 260px; border-radius: 1rem; background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.25); padding: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem;">
                    <div style="font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #d1fae5;">
                        Readiness Summary
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                        <span>Store Status</span>
                        <strong style="text-transform: capitalize;">{{ $storeStatus }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; font-size: 0.875rem;">
                        <span>Pending Documents</span>
                        <strong>{{ $pendingDocsCount }}</strong>
                    </div>
                    <a href="{{ $setupUrl }}" style="margin-top: 0.25rem; text-align: center; border-radius: 0.5rem; background: rgba(255,255,255,0.2); padding: 0.5rem; font-size: 0.75rem; font-weight: 600; color: #ffffff; text-decoration: none;">
                        Complete Setup &rarr;
                    </a>
                </div>
            </div>
        </div>
    @else
        {{-- STATE B: POST-LAUNCH --}}
        <div style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="border-radius: 1rem; background: linear-gradient(135deg, #047857 0%, #059669 55%, #0d9488 100%); padding: 1.5rem 1.75rem; color: #ffffff; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 1.5rem;">
                    <div style="flex: 1 1 320px; max-width: 42rem;">
                        <div style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 9999px; background: rgba(255,255,255,0.16); padding: 0.25rem 0.75rem; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.75rem;">
                            <span style="display: inline-block; width: 8px; height: 8px; border-radius: 9999px; background: #bef264;"></span>
                            <span>Website Live</span>
                        </div>
                        <h2 style="font-size: 1.5rem; font-weight: 700; line-height: 1.25; margin: 0 0 0.5rem 0; color: #ffffff;">
                            {{ $storeName }} — Live Storefront
                        </h2>
                        <p style="font-size: 0.875rem; color: rgba(236, 253, 245, 0.92); margin: 0 0 1.25rem 0;">
                            Your medical store website is live. Share your link, download your Counter QR, or update details anytime.
                        </p>
                        <div style="display: flex; flex-wrap: wrap; align-items: center; gap: 0.75rem;">
                            <a href="{{ $setupUrl }}"
                               style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 0.75rem; background: #ffffff; padding: 0.625rem 1.25rem; font-size: 0.875rem; font-weight: 700; color: #047857; text-decoration: none;">
                                <span>Edit Website &amp; Preview</span>
                            </a>
                            @if ($websiteUrl)
                                <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer"
                                   style="display: inline-flex; align-items: center; gap: 0.5rem; border-radius: 0.75rem; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.35); padding: 0.625rem 1rem; font-size: 0.875rem; font-weight: 600; color: #ffffff; text-decoration: none;">
                                    <span>Open Website</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- QR Showcase Card --}}
                    @php
                        $qrTarget = $websiteUrl ?: $setupUrl;
                        $qrImageUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' . urlencode($qrTarget);
                        $qrActive = ! $qrCode || $qrCode->status === 'active';
                    @endphp
                    <div style="display: flex; align-items: center; gap: 1rem; border-radius: 1rem; background: rgba(255,255,255,0.16); border: 1px solid rgba(255,255,255,0.25); padding: 1rem; flex-shrink: 0;">
                        <div style="border-radius: 0.75rem; background: #ffffff; padding: 0.5rem;">
                            <img src="{{ $qrImageUrl }}" alt="Store QR Code" style="width: 80px; height: 80px; display: block; object-fit: contain;">
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 0.375rem;">
                            <div style="font-size: 0.75rem; font-weight: 600; text-transform: uppercase; color: #d1fae5;">
                                Counter QR ({{ $qrActive ? 'Active' : 'Disabled' }})
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 0.5rem; margin-top: 0.25rem;">
                                <a href="{{ $qrImageUrl }}" download="store-qr.png" target="_blank"
                                   style="border-radius: 0.5rem; background: #ffffff; padding: 0.375rem 0.75rem; font-size: 0.75rem; font-weight: 700; color: #047857; text-decoration: none;">
                                    Download PNG
                                </a>
                                @if ($qrCode)
                                    <button type="button" wire:click="toggleQrStatus"
                                            style="border-radius: 0.5rem; background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.35); padding: 0.375rem 0.75rem; font-size: 0.75rem; font-weight: 600; color: #ffffff; cursor: pointer;">
                                        {{ $qrActive ? 'Disable QR' : 'Enable QR' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- KPI Strip (4 Cards) --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
                <div style="background: #ffffff; border-radius: 0.875rem; padding: 1.125rem; border: 1px solid rgba(15,23,42,0.08);">
                    <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Visitors</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-top: 0.25rem;">{{ number_format($visitorsCount) }}</div>
                </div>
                <div style="background: #ffffff; border-radius: 0.875rem; padding: 1.125rem; border: 1px solid rgba(15,23,42,0.08);">
                    <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">QR Scans</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-top: 0.25rem;">{{ number_format($totalScans) }}</div>
                </div>
                <div style="background: #ffffff; border-radius: 0.875rem; padding: 1.125rem; border: 1px solid rgba(15,23,42,0.08);">
                    <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Active Domain</div>
                    <div style="font-size: 0.9375rem; font-weight: 700; color: #047857; margin-top: 0.375rem; word-break: break-all;">
                        {{ $domain->domain ?? 'Subdomain Ready' }}
                    </div>
                </div>
                <div style="background: #ffffff; border-radius: 0.875rem; padding: 1.125rem; border: 1px solid rgba(15,23,42,0.08);">
                    <div style="font-size: 0.75rem; font-weight: 600; color: #64748b; text-transform: uppercase;">Compliance Health</div>
                    <div style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-top: 0.25rem;">
                        {{ $complianceScore !== null ? $complianceScore . '%' : ($hasLicense ? 'Active' : 'Pending') }}
                    </div>
                </div>
            </div>
        </div>
    @endif
</x-filament-widgets::widget>
