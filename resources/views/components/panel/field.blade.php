@props(['name', 'label', 'value' => null, 'type' => 'text', 'prefix' => null, 'hint' => null])

<div>
    <label for="{{ $name }}" class="mb-1.5 block text-sm font-semibold">{{ $label }}</label>

    <div @class(['flex items-stretch' => $prefix])>
        @if ($prefix)
            <span aria-hidden="true" class="hidden items-center rounded-l-xl border border-r-0 border-line px-3 text-sm text-muted sm:flex">{{ $prefix }}</span>
        @endif
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ $type === 'password' ? '' : old($name, $value) }}"
            aria-invalid="{{ $errors->has($name) ? 'true' : 'false' }}"
            @if ($errors->has($name)) aria-describedby="{{ $name }}-error" @endif
            {{ $attributes->class(['field min-w-0', 'sm:rounded-l-none' => $prefix]) }}>
    </div>

    @if ($hint)
        <p class="mt-1.5 text-sm text-muted">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $name }}-error" class="mt-1.5 text-sm text-signal-dark">{{ $message }}</p>
    @enderror
</div>
