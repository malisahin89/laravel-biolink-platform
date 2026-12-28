<x-layouts.panel title="Metinler" intro="Koşullar ve gizlilik sayfaları.">
    <ul class="space-y-3">
        @foreach (\App\Support\LegalPages::TITLES as $slug => $title)
            <li>
                <a href="{{ route('admin.legal.edit', $slug) }}" class="card flex flex-wrap items-center justify-between gap-3 hover:border-ink">
                    <span class="font-semibold">{{ $title }}</span>
                    <span class="text-sm text-muted">Son güncelleme: {{ \App\Support\LegalPages::date($slug) }}</span>
                </a>
            </li>
        @endforeach
    </ul>
</x-layouts.panel>
