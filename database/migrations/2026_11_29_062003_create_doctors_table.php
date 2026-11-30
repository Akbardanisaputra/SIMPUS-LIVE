<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('poli_id')
                ->constrained('polis')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('nama', 150);
            $table->string('nip', 50)->nullable();
            $table->string('sip', 80)->nullable();
            $table->string('spesialisasi', 120);
            $table->string('no_hp', 25)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
