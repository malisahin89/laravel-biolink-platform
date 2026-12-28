<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Usernames are copied, so an entry stays readable after an account is deleted.
        Schema::create('admin_logs', function (Blueprint $table) {
            $table->id();
            $table->string('actor');
            $table->string('target');
            $table->string('action');
            $table->timestamp('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_logs');
    }
};
