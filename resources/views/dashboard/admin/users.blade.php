<x-layouts.panel title="Kullanıcılar" :intro="$users->total() . ' hesap'">
    <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex gap-2">
        <input type="search" name="q" value="{{ $search }}" aria-label="Kullanıcı ara" placeholder="Ad, kullanıcı adı veya e-posta" class="field">
        <button type="submit" class="btn btn-outline">Ara</button>
    </form>

    <ul class="space-y-3">
        @forelse ($users as $account)
            <li>
                <a href="{{ route('admin.users.show', $account) }}" class="card flex flex-wrap items-center gap-3 !p-4 hover:border-ink">
                    <span class="min-w-0 flex-1">
                        <span class="block truncate font-semibold">{{ trim($account->name . ' ' . $account->surname) ?: $account->username }}</span>
                        <span class="block truncate text-sm text-muted">{{ '@' . $account->username }} · {{ $account->email }}</span>
                    </span>
                    <span class="text-sm text-muted">{{ \App\Models\User::ROLE_LABELS[$account->role] }} · {{ \App\Models\User::STATUS_LABELS[$account->status] }}</span>
                </a>
            </li>
        @empty
            <li class="card text-center text-muted">Sonuç yok.</li>
        @endforelse
    </ul>

    <x-panel.pagination :paginator="$users" />
</x-layouts.panel>
