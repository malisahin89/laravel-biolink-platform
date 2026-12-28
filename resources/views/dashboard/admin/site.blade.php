<x-layouts.panel title="Site" intro="Tüm hesapların özeti.">
    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
        @foreach ($totals as $label => $value)
            <div class="card flex flex-col-reverse">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="font-display text-4xl font-extrabold">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="card">
        <h2 class="text-lg font-bold">En çok görüntülenen sayfalar (30 gün)</h2>
        <ol class="mt-3 divide-y divide-line">
            @forelse ($top as $row)
                <li class="flex justify-between gap-3 py-3">
                    <a href="{{ route('admin.users.show', $row->username) }}" class="min-w-0 truncate hover:underline">{{ '@' . $row->username }}</a>
                    <span class="font-semibold tabular-nums">{{ $row->views }}</span>
                </li>
            @empty
                <li class="py-3 text-muted">Henüz veri yok.</li>
            @endforelse
        </ol>
    </section>

    <form method="POST" action="{{ route('admin.cache.clear') }}" class="card flex flex-wrap items-center justify-between gap-3">
        @csrf
        <div>
            <h2 class="text-lg font-bold">Önbellek</h2>
            <p class="mt-1 text-sm text-muted">Uygulama, ayar, rota ve görünüm önbelleğini temizler.</p>
        </div>
        <button type="submit" class="btn btn-outline">Önbelleği temizle</button>
    </form>
</x-layouts.panel>
