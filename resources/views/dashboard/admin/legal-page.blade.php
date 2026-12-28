<x-layouts.panel :title="$title" :intro="$changedAt ? 'Panelden düzenlenmiş metin yayında.' : 'Varsayılan metin yayında.'">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('admin.legal.index') }}" class="text-sm font-semibold underline underline-offset-4">Metinlere dön</a>
        <a href="{{ route($page) }}" target="_blank" rel="noopener" class="btn btn-outline">Sayfayı aç</a>
    </div>

    <form method="POST" action="{{ route('admin.legal.update', $page) }}" class="card space-y-4" novalidate>
        @csrf
        @method('PUT')
        <label for="body" class="block text-sm font-semibold">Metin (Markdown)</label>
        <textarea id="body" name="body" rows="28" aria-invalid="{{ $errors->has('body') ? 'true' : 'false' }}"
            class="field font-mono !text-sm">{{ old('body', $body) }}</textarea>
        @error('body')
            <p class="text-sm text-signal-dark">{{ $message }}</p>
        @enderror

        <div class="text-sm text-muted">
            <p><code>## Başlık</code>, <code>- madde</code>, <code>**kalın**</code>, <code>[yazı](https://adres)</code>. HTML etiketleri yayınlanmaz.</p>
            <p class="mt-2">Şu ifadeler sayfada güncel değerle değişir:</p>
            <ul class="mt-1">
                @foreach (\App\Support\LegalPages::placeholders() as $name => $value)
                    <li><code>{{ $name }}</code> → {{ $value }}</li>
                @endforeach
            </ul>
        </div>

        <button type="submit" class="btn btn-solid">Kaydet</button>
    </form>

    @if ($changedAt)
        <form method="POST" action="{{ route('admin.legal.reset', $page) }}" class="card flex flex-wrap items-center justify-between gap-3"
            data-confirm="Yaptığın değişiklikler silinecek. Emin misin?">
            @csrf
            @method('DELETE')
            <p class="text-sm text-muted">Projeyle gelen metne geri dön.</p>
            <button type="submit" class="btn btn-outline">Varsayılana dön</button>
        </form>
    @endif
</x-layouts.panel>
