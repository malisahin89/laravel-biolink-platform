@php
    $fullName = $user->name . ' ' . $user->surname;
    $photo = $user->profile_image
        ? asset('storage/profile_photos/' . $user->profile_image)
        : asset('dashboard/src/images/user/owner.webp');
    $phone = preg_replace('/^\+90(\d{3})(\d{3})(\d{2})(\d{2})$/', '+90 ($1) $2 $3 $4', (string) $user->phone);

    $socials = collect([
        ['github', 'GitHub', 'https://github.com/', $user->github],
        ['instagram', 'Instagram', 'https://instagram.com/', $user->instagram],
        ['youtube', 'YouTube', 'https://youtube.com/@', $user->youtube],
        ['linkedin', 'LinkedIn', 'https://linkedin.com/in/', $user->linkedin],
        ['twitter', 'X', 'https://x.com/', $user->x],
        ['facebook', 'Facebook', 'https://facebook.com/', $user->facebook],
    ])->filter(fn (array $social) => filled($social[3]));
@endphp

<x-layouts.public :title="$fullName . ' (@' . $user->username . ')'" :description="$user->bio">
    <main class="mx-auto flex min-h-svh max-w-xl flex-col px-5 py-10 sm:py-16">
        <header class="text-center">
            <button type="button" data-dialog-open aria-label="Fotoğrafı büyüt" class="rounded-full">
                <img src="{{ $photo }}" alt="{{ $fullName }}" width="128" height="128"
                    class="size-32 rounded-full border border-ink object-cover shadow-[6px_6px_0_var(--color-signal)]">
            </button>

            <h1 class="mt-6 text-4xl font-extrabold leading-tight tracking-tight [overflow-wrap:anywhere]">{{ $user->name }} {{ $user->surname }}</h1>
            <p class="mt-1 text-muted">{{ '@' . $user->username }}</p>

            @if ($user->bio)
                <p class="mx-auto mt-5 max-w-md whitespace-pre-line text-lg leading-relaxed [overflow-wrap:anywhere]">{{ $user->bio }}</p>
            @endif

            @if ($socials->isNotEmpty())
                <ul class="mt-7 flex flex-wrap justify-center gap-2 sm:gap-3">
                    @foreach ($socials as [$icon, $label, $base, $handle])
                        <li>
                            <a href="{{ $base . $handle }}" target="_blank" rel="noopener noreferrer" title="{{ $label }}"
                                aria-label="{{ $label }}"
                                class="grid size-11 place-items-center sm:size-12 rounded-full border border-line bg-white transition-colors hover:border-ink hover:bg-ink hover:text-paper">
                                <i data-lucide="{{ $icon }}" class="size-5"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </header>

        @if (filled($user->links))
            <ul class="mt-10 space-y-3">
                @foreach ($user->links as $link)
                    <li>
                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="group flex items-center gap-4 rounded-2xl border border-ink bg-white px-5 py-4 transition-colors hover:bg-lime">
                            <span class="min-w-0 flex-1">
                                <span class="block font-semibold [overflow-wrap:anywhere]">{{ $link['title'] }}</span>
                                <span class="block truncate text-sm text-muted">{{ parse_url($link['url'], PHP_URL_HOST) ?: $link['url'] }}</span>
                            </span>
                            <i data-lucide="arrow-up-right" class="size-5 shrink-0 transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5"></i>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($user->show_email || $user->phone)
            <ul class="mt-10 flex flex-col items-center gap-3 border-t border-line pt-7 text-sm">
                @if ($user->show_email)
                    <li>
                        <a href="mailto:{{ $user->email }}" class="inline-flex items-center gap-3 underline-offset-4 [overflow-wrap:anywhere] hover:underline">
                            <i data-lucide="mail" class="size-4 shrink-0"></i>{{ $user->email }}
                        </a>
                    </li>
                @endif
                @if ($user->phone)
                    <li>
                        <a href="tel:{{ $user->phone }}" class="inline-flex items-center gap-3 underline-offset-4 hover:underline">
                            <i data-lucide="phone" class="size-4 shrink-0"></i>{{ $phone }}
                        </a>
                    </li>
                @endif
            </ul>
        @endif

        <footer class="mt-auto flex flex-col items-center gap-6 pt-14">
            <button type="button" data-copy="{{ route('showprofile', $user) }}" class="btn btn-outline">
                <i data-lucide="copy" class="size-4"></i>
                <span data-copy-label aria-live="polite">Sayfa adresini kopyala</span>
            </button>
            <x-logo class="text-muted" />
        </footer>
    </main>

    <dialog aria-label="Profil fotoğrafı" class="m-auto max-w-[90vw] bg-transparent backdrop:bg-ink/85">
        <img src="{{ $photo }}" alt="{{ $fullName }}" class="max-h-[85vh] rounded-2xl">
    </dialog>
</x-layouts.public>
