<x-layouts.panel title="Kullanıcılar" :intro="$users->total() . ' hesap'">
    <form method="GET" action="{{ route('admin.users.index') }}" role="search" class="flex flex-wrap gap-2">
        <input type="search" name="q" value="{{ $search }}" aria-label="Kullanıcı ara" placeholder="Ad, kullanıcı adı veya e-posta" class="field">
        <select name="status" aria-label="Durum" class="field !w-auto">
            <option value="">Tüm durumlar</option>
            @foreach (collect(\App\Enums\UserStatus::cases())->mapWithKeys(fn ($case) => [$case->value => $case->label()])->put('closed', 'Kapalı (pasif + engelli)') as $value => $label)
                <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="role" aria-label="Rol" class="field !w-auto">
            <option value="">Tüm roller</option>
            @foreach (\App\Enums\UserRole::cases() as $case)
                <option value="{{ $case->value }}" @selected($role === $case->value)>{{ $case->label() }}</option>
            @endforeach
        </select>
        <label class="flex items-center gap-2 px-1 text-sm font-semibold">
            <input type="checkbox" name="recent" value="1" @checked($recent)> Son 30 gün
        </label>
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
                    <span class="text-sm text-muted">{{ $account->role->label() }} · {{ $account->status->label() }}</span>
                </a>
            </li>
        @empty
            <li class="card text-center text-muted">Sonuç yok.</li>
        @endforelse
    </ul>

    <x-panel.pagination :paginator="$users" />
</x-layouts.panel>
