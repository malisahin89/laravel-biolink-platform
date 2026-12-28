@props(['code', 'heading', 'message'])

<x-layouts.public :title="$code . ' — ' . $heading">
    <div class="mx-auto flex min-h-svh max-w-6xl flex-col px-5 py-5 sm:px-8">
        <x-logo class="self-start" />

        <main class="my-auto py-12">
            <p aria-hidden="true" class="font-display text-[clamp(8rem,32vw,22rem)] font-extrabold leading-[0.8] tracking-[-0.02em] text-signal">{{ $code }}</p>
            <h1 class="mt-10 text-4xl font-extrabold tracking-tight sm:text-5xl">{{ $heading }}</h1>
            <p class="mt-4 max-w-md text-lg leading-relaxed text-muted">{{ $message }}</p>
            <a href="{{ route('index') }}" class="btn btn-solid mt-8">Ana sayfaya dön</a>
        </main>
    </div>
</x-layouts.public>
