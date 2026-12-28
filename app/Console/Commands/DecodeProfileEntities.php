<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * One-off repair for profile data that was HTML-escaped before being stored.
 * Blade already escapes on output, so those values were shown as "O&#039;Brien".
 */
#[Signature('users:decode-entities {--apply : Write the changes. Without it they are only listed}')]
#[Description('Decode HTML entities that older versions stored in user profiles')]
class DecodeProfileEntities extends Command
{
    private const COLUMNS = ['name', 'surname', 'email', 'bio'];

    public function handle(): int
    {
        $changes = $this->pendingChanges();

        if ($changes === []) {
            $this->info('Nothing to clean up.');

            return self::SUCCESS;
        }

        $rows = [];

        foreach ($changes as $id => $change) {
            foreach ($change['new'] as $column => $value) {
                $rows[] = [$id, $column, $change['old'][$column], $value];
            }
        }

        $this->table(['User', 'Column', 'Stored', 'Cleaned'], $rows);

        if (! $this->option('apply')) {
            $this->warn('Dry run: nothing was changed. Run again with --apply to write these values.');

            return self::SUCCESS;
        }

        $backup = 'backups/profile-entities-'.now()->format('Ymd-His').'.json';
        $old = array_map(fn (array $change) => $change['old'], $changes);

        if (! Storage::disk('local')->put($backup, json_encode($old, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))) {
            $this->error('The backup could not be written, so nothing was changed.');

            return self::FAILURE;
        }

        DB::transaction(function () use ($changes) {
            foreach ($changes as $id => $change) {
                DB::table('users')->where('id', $id)->update($change['new']);
            }
        });

        $this->info(count($changes).' user(s) updated. Previous values: '.Storage::disk('local')->path($backup));

        return self::SUCCESS;
    }

    /**
     * @return array<int, array{old: array<string, string>, new: array<string, string>}>
     */
    private function pendingChanges(): array
    {
        $changes = [];
        $claimedEmails = [];

        foreach (DB::table('users')->orderBy('id')->lazyById() as $user) {
            $old = [];
            $new = [];

            foreach (self::COLUMNS as $column) {
                $value = $user->{$column};

                if ($value !== null && ($decoded = $this->decode($value)) !== $value) {
                    $old[$column] = $value;
                    $new[$column] = $decoded;
                }
            }

            // Addresses are unique, so a clash has to be resolved by hand.
            if (isset($new['email'])) {
                $email = mb_strtolower($new['email']);

                if (isset($claimedEmails[$email]) || DB::table('users')->where('email', $new['email'])->where('id', '!=', $user->id)->exists()) {
                    $this->warn("User {$user->id}: email left unchanged, {$new['email']} belongs to another account.");
                    unset($old['email'], $new['email']);
                } else {
                    $claimedEmails[$email] = true;
                }
            }

            $links = json_decode($user->links ?? '', true);

            if (is_array($links)) {
                $cleaned = array_map(
                    fn ($link) => array_map(fn ($value) => is_string($value) ? $this->decode($value) : $value, (array) $link),
                    $links,
                );

                if ($cleaned !== $links) {
                    $old['links'] = $user->links;
                    $new['links'] = json_encode($cleaned, JSON_THROW_ON_ERROR);
                }
            }

            if ($new !== []) {
                $changes[$user->id] = ['old' => $old, 'new' => $new];
            }
        }

        return $changes;
    }

    /**
     * Reverses htmlspecialchars() only. Saving a profile again escaped the value
     * once more, so this repeats until the value stops changing.
     */
    private function decode(string $value): string
    {
        while (($decoded = htmlspecialchars_decode($value, ENT_QUOTES)) !== $value) {
            $value = $decoded;
        }

        return $value;
    }
}
