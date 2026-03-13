<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nfe_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->unique()->constrained()->cascadeOnDelete();
            $table->enum('environment', ['homologation', 'production'])->default('homologation');
            $table->string('series', 10);
            $table->string('number', 20)->nullable();
            $table->string('access_key', 60)->nullable()->unique();
            $table->enum('status', ['pending', 'authorized', 'rejected', 'cancelled'])->default('pending');
            $table->string('protocol')->nullable();
            $table->string('xml_path')->nullable();
            $table->string('danfe_path')->nullable();
            $table->timestamp('authorized_at')->nullable();
            $table->text('rejected_reason')->nullable();
            $table->timestamps();

            $table->index(['status', 'authorized_at'], 'nfe_status_authorized_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nfe_documents');
    }
};
