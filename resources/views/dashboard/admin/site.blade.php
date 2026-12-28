<x-layouts.panel title="Site" intro="Tüm hesapların özeti.">
    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
        @foreach ($totals as [$label, $value, $filter])
            <div class="card relative flex flex-col-reverse {{ $filter ? 'hover:border-ink' : '' }}">
                <dt class="text-sm text-muted">
                    @if ($filter)
                        {{-- The stretched link makes the whole card clickable. --}}
                        <a href="{{ route('admin.users.index', $filter) }}" class="after:absolute after:inset-0">{{ $label }}</a>
                    @else
                        {{ $label }}
                    @endif
                </dt>
                <dd class="font-display text-4xl font-extrabold">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <section class="card space-y-6">
        <h2 class="text-lg font-bold">Son 30 gün</h2>

        {{-- One chart per measure: their scales differ too much to share an axis. --}}
        @foreach ($trends as $label => $points)
            @php($max = max(1, $points->max('value')))
            <figure>
                <figcaption class="flex justify-between gap-3 text-sm">
                    <span class="font-semibold">{{ $label }}</span>
                    <span class="text-muted">en yüksek gün: {{ $points->max('value') }}</span>
                </figcaption>
                <div aria-hidden="true" class="mt-2 flex h-20 items-stretch gap-0.5 border-b border-line">
                    @foreach ($points as $point)
                        <div class="group flex flex-1 items-end" title="{{ $point['date'] }}: {{ $point['value'] }}">
                            <div class="w-full rounded-t bg-signal group-hover:bg-ink" style="height: {{ $point['value'] ? max(3, round($point['value'] / $max * 100, 1)) : 0 }}%"></div>
                        </div>
                    @endforeach
                </div>
                <p aria-hidden="true" class="mt-1 flex justify-between text-xs text-muted">
                    <span>{{ $points->first()['date'] }}</span><span>{{ $points->last()['date'] }}</span>
                </p>
            </figure>
        @endforeach

        <details class="text-sm">
            <summary class="cursor-pointer font-semibold">Tablo olarak göster</summary>
            <table class="mt-3 w-full tabular-nums">
                <thead class="text-muted">
                    <tr>
                        <th scope="col" class="py-1 text-left font-semibold">Tarih</th>
                        @foreach ($trends as $label => $points)
                            <th scope="col" class="py-1 text-right font-semibold">{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach (collect($trends)->first() as $index => $day)
                        <tr>
                            <th scope="row" class="py-1 text-left font-normal">{{ $day['date'] }}</th>
                            @foreach ($trends as $points)
                                <td class="py-1 text-right">{{ $points[$index]['value'] }}</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </details>
    </section>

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
