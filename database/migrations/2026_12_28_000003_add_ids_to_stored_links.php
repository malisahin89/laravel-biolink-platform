<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('users')->whereNotNull('links')->select('id', 'links')->lazyById() as $user) {
            $links = json_decode($user->links, true);

            if (! is_array($links) || $links === []) {
                continue;
            }

            $links = array_map(fn (array $link) => [
                'id' => $link['id'] ?? (string) Str::ulid(),
                'title' => $link['title'] ?? '',
                'url' => $link['url'] ?? '',
                'active' => $link['active'] ?? true,
            ], array_values($links));

            DB::table('users')->where('id', $user->id)->update(['links' => json_encode($links)]);
        }
    }

    // The extra keys are harmless to older code.
    public function down(): void {}
};
