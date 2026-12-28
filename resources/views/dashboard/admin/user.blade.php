<x-layouts.panel :title="trim($account->name . ' ' . $account->surname) ?: $account->username" :intro="'@' . $account->username">
    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold underline underline-offset-4">Kullanıcılara dön</a>

    <dl class="card grid gap-4 sm:grid-cols-2">
        @foreach ([
            'E-posta' => $account->email,
            'Telefon' => $account->phone ?: '—',
            'Rol' => \App\Models\User::ROLE_LABELS[$account->role],
            'Durum' => \App\Models\User::STATUS_LABELS[$account->status],
            'Kayıt tarihi' => $account->created_at->format('d.m.Y'),
            'Link sayısı' => count($account->links ?? []),
            'Görüntülenme (30 gün)' => $stats['views'],
            'Tıklama (30 gün)' => $stats['clicks'],
        ] as $label => $value)
            <div class="min-w-0">
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="font-semibold [overflow-wrap:anywhere]">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    @if ($account->links)
        <section class="card">
            <h2 class="text-lg font-bold">Linkler</h2>
            <ul class="mt-3 divide-y divide-line">
                @foreach ($account->links as $link)
                    <li class="py-3 [overflow-wrap:anywhere]">
                        <p class="font-semibold">{{ $link['title'] }} @unless ($link['active'] ?? true) <span class="text-muted">(gizli)</span> @endunless</p>
                        <p class="text-sm text-muted">{{ $link['url'] }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    @if ($manageable)
        <form method="POST" action="{{ route('admin.users.update', $account) }}" class="card flex flex-wrap items-end gap-3">
            @csrf
            @method('PUT')
            <label class="text-sm font-semibold">Durum
                <select name="status" class="field mt-1.5">
                    @foreach (\App\Models\User::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($account->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="btn btn-solid">Durumu kaydet</button>
        </form>

            <form method="POST" action="{{ route('admin.users.role', $account) }}" class="card space-y-4" novalidate>
                @csrf
                @method('PUT')
                <label class="block text-sm font-semibold">Rol
                    <select name="role" class="field mt-1.5">
                        @foreach (\App\Models\User::ROLES as $value)
                            <option value="{{ $value }}" @selected($account->role === $value)>{{ \App\Models\User::ROLE_LABELS[$value] }}</option>
                        @endforeach
                    </select>
                </label>
                <p class="text-sm text-muted">Admin yapılan hesabın herkese açık sayfası kapanır.</p>
                <x-panel.field name="admin_password" type="password" label="Onaylamak için şifren" autocomplete="current-password" />
                <button type="submit" class="btn btn-solid">Rolü kaydet</button>
            </form>

            <form method="POST" action="{{ route('admin.users.destroy', $account) }}" class="card space-y-4 !border-signal-dark" novalidate
                data-confirm="{{ $account->username }} hesabı kalıcı olarak silinecek. Emin misin?">
                @csrf
                @method('DELETE')
                <h2 class="text-lg font-bold text-signal-dark">Hesabı sil</h2>
                {{-- A second field with the same name needs its own id. --}}
                <div>
                    <label for="delete_admin_password" class="mb-1.5 block text-sm font-semibold">Onaylamak için şifren</label>
                    <input id="delete_admin_password" name="admin_password" type="password" autocomplete="current-password" class="field">
                </div>
                <button type="submit" class="btn btn-outline">Hesabı sil</button>
            </form>
    @endif
</x-layouts.panel>
