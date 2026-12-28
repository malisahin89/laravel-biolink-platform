<x-layouts.auth title="E-posta doğrulama — MaliSahin89" heading="Kodu yaz." :intro="$email . ' adresine 6 haneli bir kod gönderdik.'">
    @if (session('resent'))
        <p role="status" class="mt-6 rounded-xl bg-lime px-4 py-3 text-sm font-semibold text-[#16170f]">Yeni kod gönderildi.</p>
    @endif

    <form method="POST" action="{{ route('register.verify') }}" class="mt-8 space-y-5">
        @csrf
        <x-form.input name="code" label="Kod" inputmode="numeric" autocomplete="one-time-code" maxlength="6" autofocus />
        <button type="submit" class="btn btn-solid w-full py-3.5">Kaydı tamamla</button>
    </form>

    <form method="POST" action="{{ route('register.resend') }}" class="mt-3">
        @csrf
        <button type="submit" class="btn btn-outline w-full">Kodu tekrar gönder</button>
    </form>

    <p class="mt-6 text-sm text-muted">
        Adres yanlış mı?
        <a href="{{ route('register') }}" class="font-semibold text-ink underline underline-offset-4">Geri dön ve düzelt</a>
    </p>
</x-layouts.auth>
