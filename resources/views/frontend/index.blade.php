@php($host = request()->getHost())

<x-layouts.public title="MaliSahin89 — Bütün bağlantıların tek adreste"
    description="Profilini, sosyal hesaplarını ve bağlantılarını tek bir sayfada topla ve paylaş.">

    <header class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-5 sm:px-8">
        <x-logo />

        <nav class="flex items-center gap-4 sm:gap-6">
            @auth
                <a href="{{ route('dashboard.index') }}" class="btn btn-solid">Panele git</a>
            @else
                <a href="{{ route('login') }}" class="whitespace-nowrap text-sm font-semibold underline-offset-4 hover:underline">Giriş yap</a>
                <a href="{{ route('register') }}" class="btn btn-solid max-sm:px-4">Kaydol</a>
            @endauth
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-6xl gap-16 px-5 pb-20 pt-10 sm:px-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-center lg:pb-28 lg:pt-16">
            <div class="min-w-0">
                <h1 class="text-[clamp(2.75rem,7.5vw,5.75rem)] font-extrabold leading-[1.06] tracking-[-0.035em]">
                    Tek adres.<br>
                    Bütün <span class="bg-lime px-2 [box-decoration-break:clone]">bağlantıların.</span>
                </h1>

                <p class="mt-7 max-w-md text-lg leading-relaxed text-muted">
                    Fotoğrafın, kısa tanıtımın, sosyal hesapların ve istediğin her link; paylaşması kolay tek bir sayfada.
                </p>

                <div class="mt-9 max-w-md">
                    <label for="preview-name" class="text-sm font-semibold">Adını yaz, adresini gör</label>
                    <input id="preview-name" type="text" data-slug-input autocomplete="off" placeholder="Ad Soyad" class="field mt-2">

                    <p class="mt-3 break-all text-sm text-muted">
                        {{ $host }}/<span data-slug-output class="font-semibold text-ink">adsoyad</span>
                    </p>

                    <a href="{{ auth()->check() ? route('showprofile', auth()->user()) : route('register') }}" class="btn btn-solid mt-6">
                        {{ auth()->check() ? 'Sayfanı görüntüle' : 'Sayfanı oluştur' }}
                        <i data-lucide="arrow-right" class="size-4"></i>
                    </a>
                </div>
            </div>

            <figure class="mx-auto w-full max-w-sm">
                <a href="{{ url('/malisahin') }}" class="block rotate-2 rounded-[2rem] border border-ink bg-white p-6 shadow-[10px_10px_0_var(--color-ink)]">
                    <div class="flex items-center gap-4">
                        <span class="grid size-16 shrink-0 place-items-center rounded-full bg-signal font-display text-2xl font-bold">MŞ</span>
                        <div class="min-w-0">
                            <p class="font-display text-2xl font-bold tracking-tight">Muhammet Ali Şahin</p>
                            <p class="text-sm text-muted">@malisahin</p>
                        </div>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-muted">Software Dev. | PHP | .NET | RPA | MIS</p>

                    <div class="mt-5 space-y-2.5">
                        @foreach (['Web', 'Codepen'] as $label)
                            <div @class(['flex items-center justify-between rounded-xl border border-ink px-4 py-3.5 text-sm font-semibold', 'bg-lime' => $loop->first])>
                                {{ $label }}
                                <i data-lucide="arrow-up-right" class="size-4"></i>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-5 flex justify-center gap-5">
                        @foreach (['github', 'instagram', 'youtube', 'linkedin', 'twitter', 'facebook'] as $icon)
                            <i data-lucide="{{ $icon }}" class="size-5"></i>
                        @endforeach
                    </div>
                </a>
                <figcaption class="mt-7 text-center text-xs text-muted">Örnek sayfa</figcaption>
            </figure>
        </section>

        <section class="bg-ink text-paper">
            <div class="mx-auto grid max-w-6xl gap-10 px-5 py-20 sm:px-8 lg:grid-cols-[0.8fr_1.2fr] lg:py-28">
                <h2 class="text-4xl font-bold leading-[1.05] tracking-tight sm:text-5xl">Üç adımda yayındasın.</h2>

                <ol class="divide-y divide-paper/20 border-y border-paper/20">
                    @foreach ([
                        ['Kaydol', 'Adın, e-postan ve bir şifre yeterli. Adresin adından ve soyadından oluşur.'],
                        ['Doldur', 'Panelden fotoğrafını, tanıtımını, sosyal hesaplarını ve linklerini ekle. Linkleri sürükleyip sırala.'],
                        ['Paylaş', 'Adresini biyografine, imzana ya da kartvizitine koy. Kullanıcı adını istediğin zaman değiştirebilirsin.'],
                    ] as [$step, $text])
                        <li class="grid grid-cols-[2.5rem_1fr] gap-y-2 py-7 sm:grid-cols-[3rem_9rem_1fr] sm:items-baseline">
                            <span class="font-display text-sm text-signal">0{{ $loop->iteration }}</span>
                            <h3 class="text-2xl font-bold">{{ $step }}</h3>
                            <p class="leading-relaxed text-paper/70 max-sm:col-start-2">{{ $text }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
            <h2 class="max-w-xl text-4xl font-bold leading-[1.05] tracking-tight sm:text-5xl">Sayfanda ne görünür?</h2>

            <dl class="mt-12 grid gap-x-12 sm:grid-cols-2">
                @foreach ([
                    'Profil' => 'Fotoğraf, ad soyad, kullanıcı adı ve kısa tanıtım.',
                    'Sosyal hesaplar' => 'GitHub, Facebook, X, LinkedIn, Instagram ve YouTube.',
                    'Kendi linklerin' => 'Başlığını senin verdiğin, sırasını senin belirlediğin bağlantılar.',
                    'İletişim' => 'Açmak istersen e-posta adresin, eklersen telefon numaran.',
                ] as $term => $detail)
                    <div class="border-t border-ink py-6">
                        <dt class="font-display text-xl font-bold">{{ $term }}</dt>
                        <dd class="mt-2 max-w-sm leading-relaxed text-muted">{{ $detail }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        @guest
            <section class="mx-auto max-w-6xl px-5 pb-20 sm:px-8">
                <div class="flex flex-col items-start gap-8 rounded-[2rem] bg-signal px-7 py-12 sm:px-12 lg:flex-row lg:items-center lg:justify-between">
                    <h2 class="max-w-lg text-4xl font-extrabold leading-[1.02] tracking-tight sm:text-5xl">Adresin seni bekliyor.</h2>
                    <a href="{{ route('register') }}" class="btn bg-ink text-paper hover:bg-paper hover:text-ink">Ücretsiz kaydol</a>
                </div>
            </section>
        @endguest
    </main>

    <footer class="border-t border-line">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-5 py-8 text-sm text-muted sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <p>© {{ now()->year }} MaliSahin89 · Ordu, Türkiye</p>
            <p class="flex flex-wrap gap-6">
                <a href="{{ route('terms') }}" class="underline-offset-4 hover:underline">Kullanım koşulları</a>
                <a href="{{ route('privacy') }}" class="underline-offset-4 hover:underline">Gizlilik</a>
                <a href="https://malisahin.com" class="underline-offset-4 hover:underline">malisahin.com</a>
                <a href="https://github.com/malisahin89" class="underline-offset-4 hover:underline">GitHub</a>
            </p>
        </div>
    </footer>
</x-layouts.public>
