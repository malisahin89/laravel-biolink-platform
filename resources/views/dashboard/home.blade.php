<x-layouts.panel :title="'Merhaba, ' . $user->name" intro="Sayfanın durumu burada.">
    <section class="card">
        <h2 class="text-lg font-bold">Sayfan yayında</h2>
        <p class="mt-1 text-muted [overflow-wrap:anywhere]">{{ route('showprofile', $user) }}</p>

        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('showprofile', $user) }}" target="_blank" class="btn btn-solid">
                <i data-lucide="external-link" class="size-4"></i>Sayfayı aç
            </a>
            <button type="button" data-copy="{{ route('showprofile', $user) }}" class="btn btn-outline">
                <i data-lucide="copy" class="size-4"></i>
                <span data-copy-label aria-live="polite">Adresi kopyala</span>
            </button>
        </div>
    </section>

    @push('scripts')
        @vite('resources/js/panel/qr.js')
    @endpush

    <section class="card flex flex-wrap items-center gap-5">
        <canvas id="qrCode" data-url="{{ route('showprofile', $user) }}" role="img" aria-label="Sayfanın QR kodu" class="size-40 rounded-xl bg-white"></canvas>
        <div>
            <h2 class="text-lg font-bold">QR kod</h2>
            <p class="mt-1 text-sm text-muted">Kartvizite ya da sunuma ekle.</p>
            <a id="qrDownload" download="qr-{{ $user->username }}.png" hidden class="btn btn-outline mt-4">
                <i data-lucide="download" class="size-4"></i>PNG indir
            </a>
        </div>
    </section>

    <dl class="grid grid-cols-2 gap-4">
        @foreach ([['Link', count($user->links ?? []), 'dashboard.profile.biolink'], ['Sosyal hesap', $user->socialCount(), 'dashboard.profile.edit']] as [$label, $value, $route])
            <a href="{{ route($route) }}" class="card flex flex-col-reverse hover:border-ink">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="font-display text-4xl font-extrabold">{{ $value }}</dd>
            </a>
        @endforeach
    </dl>

    <section class="card">
        <div class="flex items-baseline justify-between gap-3">
            <h2 class="text-lg font-bold">{{ $completed === count($steps) ? 'Profilin tamam' : 'Profilini tamamla' }}</h2>
            <p class="text-sm text-muted">{{ $completed }}/{{ count($steps) }}</p>
        </div>

        <progress value="{{ $completed }}" max="{{ count($steps) }}" aria-label="Profil tamamlanma durumu"
            class="mt-3 h-2 w-full appearance-none overflow-hidden rounded-full bg-line [&::-moz-progress-bar]:bg-signal [&::-webkit-progress-bar]:bg-line [&::-webkit-progress-value]:bg-signal"></progress>

        <ul class="mt-4 divide-y divide-line">
            @foreach ($steps as [$label, $done, $url])
                <li>
                    @if ($done)
                        <p class="flex items-center gap-3 py-3 text-muted">
                            <i data-lucide="check" class="size-4 shrink-0"></i>
                            <span class="line-through">{{ $label }}</span>
                            <span class="sr-only">(tamamlandı)</span>
                        </p>
                    @else
                        <a href="{{ $url }}" class="group flex items-center gap-3 py-3 font-semibold">
                            <i data-lucide="arrow-right" class="size-4 shrink-0 text-signal-dark transition-transform group-hover:translate-x-1"></i>{{ $label }}
                        </a>
                    @endif
                </li>
            @endforeach
        </ul>
    </section>
</x-layouts.panel>
