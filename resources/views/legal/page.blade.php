<x-layouts.legal :title="\App\Support\LegalPages::TITLES[$page]" :date="\App\Support\LegalPages::date($page)">
    {{-- Built from Markdown with raw HTML stripped. --}}
    {!! \App\Support\LegalPages::html($page) !!}
</x-layouts.legal>
