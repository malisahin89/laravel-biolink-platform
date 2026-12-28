@props(['name', 'label', 'type' => 'text', 'value' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold">{{ $label }}</label>

    @if ($type === 'password')
        <div class="relative">
            <input id="{{ $name }}" name="{{ $name }}" type="password" required
                aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" {{ $attributes->class('field pr-12') }}>
            <button type="button" data-password-toggle="{{ $name }}" aria-pressed="false" aria-label="Şifreyi göster"
                class="absolute inset-y-0 right-0 grid w-12 place-items-center rounded-r-xl text-muted hover:text-ink">
                <i data-lucide="eye" class="size-5"></i>
                <i data-lucide="eye-off" class="hidden size-5"></i>
            </button>
        </div>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" required
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}" {{ $attributes->class('field') }}>
    @endif

    @error($name)
        <p class="mt-1.5 text-sm text-signal-dark">{{ $message }}</p>
    @enderror
</div>
