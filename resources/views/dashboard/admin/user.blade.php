<x-layouts.panel :title="trim($account->name . ' ' . $account->surname) ?: $account->username" :intro="'@' . $account->username">
    <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold underline underline-offset-4">Kullanıcılara dön</a>

    <dl class="card grid gap-4 sm:grid-cols-2">
        @foreach ([
            'E-posta' => $account->email,
            'Telefon' => $account->phone ?: '—',
            'Rol' => \App\Models\User::ROLE_LABELS[$account->role],
            'Durum' => \App\Models\User::STATUS_LABELS[$account->status],
            'Kapatma sebebi' => $account->status_reason ?: '—',
            'Kayıt tarihi' => $account->created_at->timezone(config('app.display_timezone'))->format('d.m.Y'),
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

    @error('item')
        <p role="alert" class="text-sm text-signal-dark">{{ $message }}</p>
    @enderror

    @php
        $socials = array_filter(\App\Models\User::SOCIALS, fn ($column) => filled($account->{$column}), ARRAY_FILTER_USE_KEY);

        // Each removable piece: its form value, heading and text.
        $content = [];

        if (filled($account->bio)) {
            $content[] = ['bio', 'Bio', $account->bio];
        }

        foreach ($socials as $column => $social) {
            $content[] = ['social:'.$column, $social['label'], $social['url'].$account->{$column}];
        }

        foreach ($account->links ?? [] as $link) {
            $hidden = ($link['active'] ?? true) ? '' : ' (gizli)';
            $content[] = ['link:'.($link['id'] ?? ''), $link['title'].$hidden, $link['url']];
        }
    @endphp

    <section class="card">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-lg font-bold">İçerik</h2>
            @if ($account->hasPublicPage())
                <a href="{{ route('showprofile', $account) }}" target="_blank" rel="noopener" class="btn btn-outline">Herkese açık sayfayı aç</a>
            @endif
        </div>

        <div class="mt-3 flex items-center gap-3">
            <img src="{{ $account->photoUrl() }}" alt="Profil fotoğrafı" width="96" height="96" class="size-24 rounded-full border border-line object-cover">
            @if ($manageable && $account->profile_image)
                <form method="POST" action="{{ route('admin.users.content', $account) }}" data-confirm="Profil fotoğrafı kalıcı olarak silinecek. Emin misin?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" name="item" value="photo" class="btn btn-outline">Fotoğrafı kaldır</button>
                </form>
            @endif
        </div>

        <ul class="mt-3 divide-y divide-line">
            @forelse ($content as [$item, $heading, $text])
                <li class="flex items-center justify-between gap-3 py-3">
                    <div class="min-w-0 [overflow-wrap:anywhere]">
                        <p class="font-semibold">{{ $heading }}</p>
                        <p class="whitespace-pre-line text-sm text-muted">{{ $text }}</p>
                    </div>
                    @if ($manageable)
                        <form method="POST" action="{{ route('admin.users.content', $account) }}" data-confirm="Bu içerik kalıcı olarak kaldırılacak. Emin misin?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" name="item" value="{{ $item }}" class="text-sm font-semibold text-signal-dark underline underline-offset-4">Kaldır</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="py-3 text-muted">Bio, sosyal hesap veya link yok.</li>
            @endforelse
        </ul>
    </section>

    <section class="card">
        <h2 class="text-lg font-bold">İşlem geçmişi</h2>
        <ul class="mt-3 divide-y divide-line">
            @forelse ($history as $log)
                <li class="py-3 [overflow-wrap:anywhere]">
                    <p><strong>{{ $log->actor }}</strong>: {{ $log->action }}</p>
                    <p class="text-sm text-muted">{{ $log->created_at->timezone(config('app.display_timezone'))->format('d.m.Y H:i') }}</p>
                </li>
            @empty
                <li class="py-3 text-muted">Henüz kayıt yok.</li>
            @endforelse
        </ul>
    </section>

    @if ($manageable)
        <form method="POST" action="{{ route('admin.users.update', $account) }}" class="card flex flex-wrap items-end gap-3"
            data-confirm="{{ $account->username }} hesabının durumu kaydedilecek. Emin misin?">
            @csrf
            @method('PUT')
            <label class="text-sm font-semibold">Durum
                <select name="status" class="field mt-1.5">
                    @foreach (\App\Models\User::STATUS_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($account->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="min-w-0 flex-1 text-sm font-semibold">Kapatma sebebi (yalnızca adminler görür)
                <input name="status_reason" value="{{ old('status_reason', $account->status_reason) }}" maxlength="200" class="field mt-1.5">
            </label>
            <button type="submit" class="btn btn-solid">Durumu kaydet</button>
        </form>

        <form method="POST" action="{{ route('admin.users.password-reset', $account) }}" class="card flex flex-wrap items-center justify-between gap-3">
            @csrf
            <div>
                <h2 class="text-lg font-bold">Şifre sıfırlama</h2>
                <p class="mt-1 text-sm text-muted">Kullanıcının e-postasına bağlantı gönderir.</p>
                @error('reset')
                    <p class="mt-1 text-sm text-signal-dark">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit" class="btn btn-outline">Bağlantı gönder</button>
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
