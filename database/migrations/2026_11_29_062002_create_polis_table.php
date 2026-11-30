<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('polis', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 120);
            $table->string('kode', 10)->unique();
            $table->text('deskripsi');
            $table->string('ikon', 50)->default('🩺');
            $table->unsignedInteger('kuota_per_hari')->default(50);
            $table->string('ruangan', 60)->default('Ruang 01');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('polis');
    }
};
