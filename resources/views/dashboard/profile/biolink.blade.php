@php
    $links = old('links', $user->links ?? []);
    $max = \App\Http\Requests\Dashboard\UpdateBioLinksRequest::MAX_LINKS;
@endphp

<x-layouts.panel title="Linkler" intro="Sayfanda bu sırayla görünürler. Sürükleyerek veya oklarla sırala.">
    @push('scripts')
        @vite('resources/js/panel/biolink.js')
    @endpush

    <form id="linkForm" method="POST" action="{{ route('dashboard.profile.biolink.update') }}" novalidate>
        @csrf
        @method('PUT')

        @error('links')
            <p class="mb-3 text-sm text-signal-dark">{{ $message }}</p>
        @enderror

        <ul id="linkList" class="space-y-3" data-max="{{ $max }}" data-next-index="{{ (int) collect($links)->keys()->max() + 1 }}">
            @foreach ($links as $index => $link)
                @include('dashboard.profile.link-row')
            @endforeach
        </ul>

        <p id="emptyState" @if ($links) hidden @endif class="card border-dashed text-center text-muted">
            Henüz link yok. İlkini ekle.
        </p>

        <div class="sticky bottom-0 -mx-4 mt-4 flex flex-wrap items-center gap-3 border-t border-line bg-paper px-4 py-4 sm:mx-0 sm:px-0">
            <button type="button" id="addLink" class="btn btn-outline disabled:opacity-40">
                <i data-lucide="plus" class="size-4"></i>Link ekle
            </button>
            <button type="submit" class="btn btn-solid">Kaydet</button>
            <p id="unsaved" hidden role="status" class="text-sm text-muted">Kaydedilmemiş değişiklik var</p>
        </div>
    </form>

    <template id="linkRowTemplate">
        @include('dashboard.profile.link-row', ['index' => '__INDEX__', 'link' => []])
    </template>
</x-layouts.panel>
