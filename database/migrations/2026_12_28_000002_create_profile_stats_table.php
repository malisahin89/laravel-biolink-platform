<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Daily totals only: no visitor data is stored.
        Schema::create('profile_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('link_id', 26)->default(''); // empty for page views
            $table->date('date');
            $table->unsignedBigInteger('hits')->default(0);
            $table->unique(['user_id', 'link_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profile_stats');
    }
};
