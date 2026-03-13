<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('idempotency_keys', function (Blueprint $table) {
            $table->id();
            $table->string('key', 120);
            $table->string('route', 190);
            $table->string('request_hash', 64);
            $table->unsignedSmallInteger('response_code');
            $table->longText('response_body');
            $table->timestamp('created_at');

            $table->unique(['key', 'route'], 'idempotency_key_route_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('idempotency_keys');
    }
};
