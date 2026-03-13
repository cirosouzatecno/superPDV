<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('scope_type', 30)->default('global');
            $table->unsignedBigInteger('scope_id')->nullable();
            $table->string('key', 120);
            $table->json('value')->nullable();
            $table->string('value_type', 20)->default('string');
            $table->timestamps();

            $table->unique(['scope_type', 'scope_id', 'key'], 'settings_scope_key_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
