<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Only texts changed in the panel; the others are read from resources/legal.
        Schema::create('legal_pages', function (Blueprint $table) {
            $table->string('slug')->primary();
            $table->longText('body');
            $table->timestamp('updated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_pages');
    }
};
