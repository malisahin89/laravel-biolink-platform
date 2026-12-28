<x-layouts.auth title="Yeni şifre — MaliSahin89" heading="Yeni şifreni belirle." intro="En az 8 karakter olmalı.">
    <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">

        <x-form.input name="email" type="email" label="E-posta" :value="$email" autocomplete="email" />
        <x-form.input name="password" type="password" label="Yeni şifre" autocomplete="new-password" minlength="8" autofocus />
        <x-form.input name="password_confirmation" type="password" label="Yeni şifre tekrar" autocomplete="new-password" />

        <button type="submit" class="btn btn-solid w-full py-3.5">Şifreyi kaydet</button>
    </form>
</x-layouts.auth>
