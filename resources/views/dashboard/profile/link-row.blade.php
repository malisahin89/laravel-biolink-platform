<li class="card flex items-start gap-2 !p-4 sm:gap-3">
    <span data-handle aria-hidden="true" title="Sürükleyerek sırala" class="mt-3 hidden cursor-grab touch-none text-muted sm:block">
        <i data-lucide="grip-vertical" class="size-5"></i>
    </span>

    <div class="grid min-w-0 flex-1 gap-3">
        <input type="hidden" name="links[{{ $index }}][id]" value="{{ $link['id'] ?? '' }}">
        @foreach (['title' => ['Başlık', 'text', 'Blogum'], 'url' => ['Adres', 'url', 'https://…']] as $key => [$label, $type, $placeholder])
            <div>
                <input name="links[{{ $index }}][{{ $key }}]" type="{{ $type }}" value="{{ $link[$key] ?? '' }}"
                    placeholder="{{ $placeholder }}" aria-label="{{ $label }}" maxlength="255"
                    aria-invalid="{{ $errors->has("links.$index.$key") ? 'true' : 'false' }}" class="field">
                @error("links.$index.$key")
                    <p class="mt-1.5 text-sm text-signal-dark">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        {{-- The hidden field sends "0" when the box is unchecked --}}
        <input type="hidden" name="links[{{ $index }}][active]" value="0">
        <label class="flex items-center gap-2.5 text-sm">
            <input type="checkbox" name="links[{{ $index }}][active]" value="1" class="size-4 accent-signal" @checked($link['active'] ?? true)>
            Sayfamda göster
        </label>
    </div>

    <div class="flex flex-col">
        @foreach ([['data-move=up', 'arrow-up', 'Yukarı taşı'], ['data-move=down', 'arrow-down', 'Aşağı taşı'], ['data-remove', 'trash-2', 'Linki sil']] as [$attribute, $icon, $label])
            <button type="button" {{ $attribute }} aria-label="{{ $label }}" title="{{ $label }}"
                class="grid size-9 place-items-center rounded-full text-muted hover:text-ink">
                <i data-lucide="{{ $icon }}" class="size-4"></i>
            </button>
        @endforeach
    </div>
</li>
