<x-layouts.auth title="Şifremi unuttum — MaliSahin89" heading="Şifreni mi unuttun?" intro="E-posta adresini yaz, sıfırlama linki gönderelim.">
    @if (session('status'))
        <p role="status" class="mt-6 rounded-xl bg-lime px-4 py-3 text-sm font-semibold text-[#16170f]">{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <x-form.input name="email" type="email" label="E-posta" autocomplete="email" autofocus />
        <button type="submit" class="btn btn-solid w-full py-3.5">Link gönder</button>
    </form>

    <p class="mt-6 text-sm text-muted">
        <a href="{{ route('login') }}" class="font-semibold text-ink underline underline-offset-4">Girişe dön</a>
    </p>
</x-layouts.auth>
