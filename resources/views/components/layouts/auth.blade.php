@props(['title', 'heading', 'intro'])

<x-layouts.public :title="$title">
    <div class="grid min-h-svh lg:grid-cols-[1.1fr_0.9fr]">
        <div class="flex flex-col px-5 py-5 sm:px-10">
            <x-logo class="self-start" />

            <main class="mx-auto my-auto w-full max-w-sm py-12">
                <h1 class="text-4xl font-extrabold leading-[1.05] tracking-tight">{{ $heading }}</h1>
                <p class="mt-3 text-muted">{{ $intro }}</p>

                {{ $slot }}
            </main>
        </div>

        <aside class="hidden flex-col justify-end overflow-hidden bg-ink p-12 text-paper lg:flex">
            <p aria-hidden="true" class="-ml-3 font-display text-[18rem] font-extrabold leading-[0.75] text-signal">@</p>
            <p class="mt-12 max-w-md font-display text-4xl font-bold leading-[1.1] tracking-tight">
                Bir kez hazırla, her yerde aynı adresi paylaş.
            </p>
        </aside>
    </div>
</x-layouts.public>
