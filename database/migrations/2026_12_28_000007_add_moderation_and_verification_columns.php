<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status_reason')->nullable()->after('status');
        });

        // No foreign key: entries outlive the account they are about.
        Schema::table('admin_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('target_id')->nullable()->index()->after('target');
        });

        // Older entries only hold the username. An account created after the entry is someone else.
        DB::table('admin_logs')->where('target', '!=', 'site')->update([
            'target_id' => DB::raw('(select users.id from users where users.username = admin_logs.target and users.created_at <= admin_logs.created_at)'),
        ]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status_reason');
        });

        Schema::table('admin_logs', function (Blueprint $table) {
            $table->dropIndex(['target_id']);
            $table->dropColumn('target_id');
        });
    }
};
