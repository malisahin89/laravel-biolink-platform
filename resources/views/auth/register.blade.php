<x-layouts.auth title="Kaydol — MaliSahin89" heading="Sayfanı oluştur." intro="Birkaç bilgi yeterli, gerisini panelden eklersin.">
    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div class="grid gap-5 sm:grid-cols-2">
            <x-form.input name="name" label="Ad" autocomplete="given-name" autofocus />
            <x-form.input name="surname" label="Soyad" autocomplete="family-name" />
        </div>
        <div>
            <x-form.input name="username" label="Kullanıcı adı" autocomplete="username" autocapitalize="none" spellcheck="false" data-username="{{ route('register.username') }}" />
            <p data-username-error role="alert" class="mt-1.5 text-sm text-signal-dark" hidden></p>
        </div>
        <x-form.input name="email" type="email" label="E-posta" autocomplete="email" />
        <x-form.input name="password" type="password" label="Şifre (en az 8 karakter)" autocomplete="new-password" minlength="8" />
        <x-form.input name="password_confirmation" type="password" label="Şifre tekrar" autocomplete="new-password" />

        <div>
            <label class="flex items-start gap-2.5 text-sm leading-relaxed">
                <input type="checkbox" name="terms" value="1" required class="mt-1 size-4 accent-ink" @checked(old('terms'))>
                <span><a href="{{ route('terms') }}" target="_blank" class="underline underline-offset-4">Kullanım koşullarını</a> kabul ediyorum, <a href="{{ route('privacy') }}" target="_blank" class="underline underline-offset-4">gizlilik metnini</a> okudum.</span>
            </label>
            @error('terms')
                <p class="mt-1.5 text-sm text-signal-dark">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn btn-solid w-full py-3.5">Hesap oluştur</button>
    </form>

    <p class="mt-6 text-sm text-muted">
        Zaten üye misin?
        <a href="{{ route('login') }}" class="font-semibold text-ink underline underline-offset-4">Giriş yap</a>
    </p>
</x-layouts.auth>
