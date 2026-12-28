<?php

namespace App\Support;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/** The terms and the privacy notice: Markdown that administrators can change. */
class LegalPages
{
    public const TITLES = ['terms' => 'Kullanım koşulları', 'privacy' => 'Gizlilik ve KVKK aydınlatma metni'];

    /** Date of the texts in resources/legal. */
    private const DEFAULT_DATE = '2026-12-28';

    /** Values the application decides; the texts name them so that they never fall behind. */
    public static function placeholders(): array
    {
        return [
            '{{kullanici_adi_gun}}' => ReleasedUsernames::HOLD_DAYS,
            '{{mail_siniri}}' => MailLimit::PER_HOUR,
            '{{cerez_adi}}' => config('session.cookie'),
            '{{oturum_dakika}}' => config('session.lifetime'),
        ];
    }

    public static function body(string $slug): string
    {
        return DB::table('legal_pages')->where('slug', $slug)->value('body') ?? file_get_contents(resource_path("legal/{$slug}.md"));
    }

    public static function html(string $slug): string
    {
        // Raw HTML and script links are dropped, whoever typed them.
        return Str::markdown(strtr(self::body($slug), self::placeholders()), ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    /** When the text was last changed in the panel, or null while it is the default. */
    public static function changedAt(string $slug): ?CarbonImmutable
    {
        $time = DB::table('legal_pages')->where('slug', $slug)->value('updated_at');

        return $time ? CarbonImmutable::parse($time, 'UTC') : null;
    }

    public static function date(string $slug): string
    {
        return self::changedAt($slug)?->timezone(config('app.display_timezone'))->format('d.m.Y')
            ?? CarbonImmutable::parse(self::DEFAULT_DATE)->format('d.m.Y');
    }

    public static function save(string $slug, string $body): void
    {
        DB::table('legal_pages')->updateOrInsert(['slug' => $slug], ['body' => $body, 'updated_at' => now()]);
    }

    public static function reset(string $slug): void
    {
        DB::table('legal_pages')->where('slug', $slug)->delete();
    }
}
