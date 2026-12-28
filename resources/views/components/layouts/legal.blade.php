@props(['title', 'date'])

<x-layouts.public :title="$title . ' — MaliSahin89'">
    <div class="mx-auto max-w-2xl px-5 py-5 sm:px-8">
        <x-logo />

        <main class="py-12 leading-relaxed [overflow-wrap:anywhere] [&_h2]:mt-10 [&_h2]:text-xl [&_h2]:font-bold [&_a]:underline [&_h3]:mt-6 [&_h3]:font-bold [&_li]:mt-1.5 [&_p]:mt-3 [&_ul]:mt-3 [&_ul]:list-disc [&_ul]:pl-5">
            <h1 class="text-4xl font-extrabold tracking-tight">{{ $title }}</h1>
            <p class="text-sm text-muted">Son güncelleme: {{ $date }}</p>

            {{ $slot }}

            <p class="mt-10 flex flex-wrap gap-6 border-t border-line pt-5 text-sm">
                <a href="{{ route('terms') }}" class="underline underline-offset-4">Kullanım koşulları</a>
                <a href="{{ route('privacy') }}" class="underline underline-offset-4">Gizlilik ve KVKK</a>
            </p>
        </main>
    </div>
</x-layouts.public>
