<x-layouts.panel title="İşlem kaydı" intro="Yöneticilerin yaptığı değişiklikler.">
    <ul class="card divide-y divide-line">
        @forelse ($logs as $log)
            <li class="py-3 [overflow-wrap:anywhere]">
                <p><strong>{{ $log->actor }}</strong> → {{ $log->target }}: {{ $log->action }}</p>
                <p class="text-sm text-muted">{{ $log->created_at->timezone('Europe/Istanbul')->format('d.m.Y H:i') }}</p>
            </li>
        @empty
            <li class="py-3 text-muted">Henüz kayıt yok.</li>
        @endforelse
    </ul>

    <x-panel.pagination :paginator="$logs" />
</x-layouts.panel>
