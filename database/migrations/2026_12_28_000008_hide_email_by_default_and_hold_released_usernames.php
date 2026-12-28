<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only new accounts: what existing members have chosen stays as it is.
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('show_email')->default(false)->change();
        });

        // A username that was given up is not handed to someone else right away.
        Schema::create('released_usernames', function (Blueprint $table) {
            $table->string('username')->primary();
            $table->unsignedBigInteger('user_id')->nullable(); // empty once the account is deleted
            $table->timestamp('released_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('show_email')->default(true)->change();
        });

        Schema::dropIfExists('released_usernames');
    }
};
