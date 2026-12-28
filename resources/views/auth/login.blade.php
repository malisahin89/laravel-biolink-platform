<x-layouts.auth title="Giriş yap — MaliSahin89" heading="Tekrar hoş geldin." intro="Sayfanı düzenlemek için giriş yap.">
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <x-form.input name="email" type="email" label="E-posta" autocomplete="email" autofocus />
        <x-form.input name="password" type="password" label="Şifre" autocomplete="current-password" />

        <label class="flex items-center gap-2.5 text-sm">
            <input type="checkbox" name="remember" class="size-4 accent-ink" @checked(old('remember'))>
            Beni hatırla
        </label>

        <button type="submit" class="btn btn-solid w-full py-3.5">Giriş yap</button>
    </form>

    <p class="mt-6 text-sm text-muted">
        Hesabın yok mu?
        <a href="{{ route('register') }}" class="font-semibold text-ink underline underline-offset-4">Kaydol</a>
    </p>
</x-layouts.auth>
