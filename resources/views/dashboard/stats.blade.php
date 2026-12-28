<x-layouts.panel title="İstatistik" intro="Son 30 gün. Kendi ziyaretlerin sayılmaz.">
    <dl class="grid grid-cols-2 gap-4">
        @foreach (['Görüntülenme' => $stats['views'], 'Link tıklaması' => $stats['clicks']] as $label => $value)
            <div class="card flex flex-col-reverse">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="font-display text-4xl font-extrabold">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="card">
        <h2 class="text-lg font-bold">Linkler</h2>
        <ul class="mt-3 divide-y divide-line">
            @forelse ($links as $link)
                <li class="flex items-center justify-between gap-3 py-3">
                    <span class="min-w-0 truncate">{{ $link['title'] }}</span>
                    <span class="font-semibold tabular-nums">{{ $stats['links'][$link['id'] ?? ''] ?? 0 }}</span>
                </li>
            @empty
                <li class="py-3 text-muted">Henüz link yok.</li>
            @endforelse
        </ul>
    </section>

    <section class="card">
        <h2 class="text-lg font-bold">Günlük</h2>
        @if ($stats['days']->isEmpty())
            <p class="mt-3 text-muted">Henüz veri yok.</p>
        @else
            <table class="mt-3 w-full text-sm tabular-nums">
                <thead class="text-muted">
                    <tr>
                        <th scope="col" class="py-2 text-left font-semibold">Tarih</th>
                        <th scope="col" class="py-2 text-right font-semibold">Görüntülenme</th>
                        <th scope="col" class="py-2 text-right font-semibold">Tıklama</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($stats['days'] as $day)
                        <tr>
                            <th scope="row" class="py-2 text-left font-normal">{{ $day['date']->format('d.m.Y') }}</th>
                            <td class="py-2 text-right">{{ $day['views'] }}</td>
                            <td class="py-2 text-right">{{ $day['clicks'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</x-layouts.panel>
