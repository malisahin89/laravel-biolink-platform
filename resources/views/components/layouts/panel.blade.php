@props(['title', 'intro' => null])

@php
    $user = auth()->user();
    // Administrators manage the site; everyone else manages their own page.
    $nav = $user->isAdmin()
        ? [
            ['admin.site', 'Site', 'globe'],
            ['admin.users.*', 'Kullanıcılar', 'users', 'admin.users.index'],
            ['admin.legal.*', 'Metinler', 'file-text', 'admin.legal.index'],
            ['admin.logs', 'İşlem kaydı', 'history'],
        ]
        : [
            ['dashboard.index', 'Genel bakış', 'layout-grid'],
            ['dashboard.profile.edit', 'Profil', 'user-round'],
            ['dashboard.profile.biolink', 'Linkler', 'link'],
            ['dashboard.stats', 'İstatistik', 'chart-column'],
        ];
    $nav[] = ['dashboard.security', 'Güvenlik', 'shield'];
@endphp

<!DOCTYPE html>
<html lang="tr">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} — Panel</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    {{-- Runs before the first paint so that the dark theme does not flash. --}}
    <script>
        const theme = localStorage.getItem('theme');
        document.documentElement.classList.toggle('dark', theme ? theme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches);
    </script>
    @vite(['resources/css/app.css', 'resources/js/panel/panel.js'])
    @stack('scripts')
</head>

<body class="min-h-svh font-sans lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
    <a href="#icerik" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-paper">İçeriğe geç</a>

    <header class="border-b border-line lg:sticky lg:top-0 lg:flex lg:h-svh lg:flex-col lg:border-b-0 lg:border-r">
        <div class="flex items-center justify-between gap-3 px-4 py-4 lg:px-6 lg:py-6">
            <x-logo />
        </div>

        <nav aria-label="Panel" class="px-2 pb-3 lg:px-4">
            {{-- Below lg every item gets an equal column, so the bar never scrolls sideways. --}}
            <ul class="grid grid-cols-5 lg:flex lg:flex-col lg:gap-1">
                {{-- The optional fourth item is the address, when the first one is a pattern. --}}
                @foreach ($nav as $item)
                    @php([$route, $label, $icon] = $item)
                    <li>
                        <a href="{{ route($item[3] ?? $route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                            class="flex h-full flex-col items-center gap-1 rounded-2xl px-0.5 py-2 text-center text-[0.6875rem] leading-tight font-semibold text-muted hover:text-ink aria-[current=page]:bg-ink aria-[current=page]:text-paper lg:flex-row lg:gap-3 lg:rounded-full lg:px-4 lg:py-2.5 lg:text-left lg:text-sm">
                            <i data-lucide="{{ $icon }}" class="size-5 shrink-0 lg:size-4"></i>{{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="flex items-center gap-3 border-t border-line px-4 py-3 lg:mt-auto lg:flex-wrap lg:px-5 lg:py-4">
            <img src="{{ $user->photoUrl() }}" alt="" width="40" height="40" class="size-10 shrink-0 rounded-full border border-line object-cover">
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold">{{ $user->isAdmin() ? 'Admin' : $user->name . ' ' . $user->surname }}</p>
                <p class="truncate text-sm text-muted">{{ $user->isAdmin() ? $user->email : '@' . $user->username }}</p>
            </div>
            <div class="flex shrink-0 gap-1 lg:w-full lg:justify-end">
                <button type="button" data-theme-toggle aria-label="Açık / koyu tema" title="Açık / koyu tema"
                    class="grid size-10 shrink-0 place-items-center rounded-full text-muted hover:text-ink">
                    <i data-lucide="moon" class="size-5 dark:hidden"></i>
                    <i data-lucide="sun" class="hidden size-5 dark:block"></i>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" aria-label="Çıkış yap" title="Çıkış yap"
                        class="grid size-10 shrink-0 place-items-center rounded-full text-muted hover:text-signal-dark">
                        <i data-lucide="log-out" class="size-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main id="icerik" class="min-w-0 px-4 py-8 sm:px-8 lg:py-12">
        <div class="mx-auto max-w-3xl">
            <h1 class="text-3xl font-extrabold tracking-tight [overflow-wrap:anywhere] sm:text-4xl">{{ $title }}</h1>
            @if ($intro)
                <p class="mt-2 text-muted">{{ $intro }}</p>
            @endif

            @if (session('success'))
                <p role="status" class="mt-6 flex items-center gap-2 rounded-xl bg-lime px-4 py-3 text-sm font-semibold text-[#16170f]">
                    <i data-lucide="check" class="size-4 shrink-0"></i>{{ session('success') }}
                </p>
            @endif

            @if ($errors->any())
                <p role="alert" class="mt-6 rounded-xl border border-signal-dark px-4 py-3 text-sm font-semibold text-signal-dark">
                    Kaydedilemedi. İşaretli alanları kontrol edin.
                </p>
            @endif

            <div class="mt-8 space-y-6">{{ $slot }}</div>
        </div>
    </main>
</body>

</html>
