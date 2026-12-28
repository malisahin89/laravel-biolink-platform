<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // The site statistics filter every account's rows by date.
    public function up(): void
    {
        Schema::table('profile_stats', function (Blueprint $table) {
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::table('profile_stats', function (Blueprint $table) {
            $table->dropIndex(['date']);
        });
    }
};
