<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class UpdateBioLinksRequest extends FormRequest
{
    public const MAX_LINKS = 50;

    protected function prepareForValidation(): void
    {
        $links = $this->input('links');

        if (! is_array($links)) {
            return;
        }

        // Empty rows are dropped. Keys are kept so that errors point at the right row.
        $this->merge(['links' => collect($links)
            ->map(fn ($link) => [
                'id' => (string) data_get($link, 'id'),
                'title' => trim(strip_tags((string) data_get($link, 'title'))),
                'url' => trim(strip_tags((string) data_get($link, 'url'))),
                'active' => filter_var(data_get($link, 'active', true), FILTER_VALIDATE_BOOLEAN),
            ])
            ->reject(fn (array $link) => $link['title'] === '' && $link['url'] === '')
            ->all()]);
    }

    public function rules(): array
    {
        return [
            'links' => ['nullable', 'array', 'max:'.self::MAX_LINKS],
            'links.*.title' => ['required', 'string', 'max:255'],
            // Only web addresses: the value ends up in an href on the public page.
            'links.*.url' => ['required', 'string', 'url:http,https', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'links.max' => 'En fazla :max link ekleyebilirsiniz.',
            'links.*.title.required' => 'Başlık zorunludur.',
            'links.*.title.max' => 'Başlık en fazla :max karakter olabilir.',
            'links.*.url.required' => 'URL zorunludur.',
            'links.*.url.url' => 'http:// veya https:// ile başlayan geçerli bir adres girin.',
            'links.*.url.max' => 'URL en fazla :max karakter olabilir.',
        ];
    }

    /**
     * The links in the order they were submitted.
     *
     * @return list<array{id: string, title: string, url: string, active: bool}>
     */
    public function links(): array
    {
        $seen = [];

        return array_values(array_map(function (array $link) use (&$seen) {
            // The id ties click counts to a link, so it must be well formed and unique.
            if (! Str::isUlid($link['id']) || isset($seen[$link['id']])) {
                $link['id'] = (string) Str::ulid();
            }

            $seen[$link['id']] = true;

            return $link;
        }, $this->input('links') ?? []));
    }
}
