<x-layouts.panel title="Güvenlik" intro="Şifren ve hesabın.">
    <form method="POST" action="{{ route('dashboard.security.password') }}" class="card space-y-5" novalidate>
        @csrf
        @method('PUT')
        <h2 class="text-lg font-bold">Şifre değiştir</h2>

        <x-panel.field name="current_password" type="password" label="Mevcut şifre" autocomplete="current-password" />
        <x-panel.field name="password" type="password" label="Yeni şifre" autocomplete="new-password" hint="En az 8 karakter. Diğer cihazlardaki oturumlar kapanır." />
        <x-panel.field name="password_confirmation" type="password" label="Yeni şifre tekrar" autocomplete="new-password" />

        <button type="submit" class="btn btn-solid">Şifreyi değiştir</button>
    </form>

    @if (auth()->user()->isAdmin())
        @if ($pending = auth()->user()->pending_email)
            <section class="card flex flex-wrap items-center justify-between gap-3 !border-signal">
                <p class="min-w-0 text-sm [overflow-wrap:anywhere]"><strong>{{ $pending }}</strong> adresi onay bekliyor.</p>
                <form method="POST" action="{{ route('dashboard.email.cancel') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline">İptal et</button>
                </form>
            </section>
        @endif

        <form method="POST" action="{{ route('dashboard.security.email') }}" class="card space-y-5" novalidate>
            @csrf
            @method('PUT')
            <h2 class="text-lg font-bold">E-posta değiştir</h2>

            <x-panel.field name="email" type="email" label="Yeni e-posta" :value="auth()->user()->email" autocomplete="email" />
            <x-panel.field name="email_password" type="password" label="Onaylamak için şifren" autocomplete="current-password" />

            <button type="submit" class="btn btn-solid">Onay linki gönder</button>
        </form>
    @endif

    @unless (auth()->user()->isAdmin())
    <form method="POST" action="{{ route('dashboard.account.destroy') }}" class="card space-y-5 !border-signal-dark" novalidate
        data-confirm="Hesabın ve sayfan kalıcı olarak silinecek. Emin misin?">
        @csrf
        @method('DELETE')
        <div>
            <h2 class="text-lg font-bold text-signal-dark">Hesabı sil</h2>
            <p class="mt-1 text-sm text-muted">Profilin, linklerin, fotoğrafın ve istatistiklerin silinir. Geri alınamaz.</p>
        </div>

        <x-panel.field name="delete_password" type="password" label="Onaylamak için şifren" autocomplete="current-password" />

        <button type="submit" class="btn btn-outline">Hesabımı sil</button>
    </form>
    @endunless
</x-layouts.panel>
