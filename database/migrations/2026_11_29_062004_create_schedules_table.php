<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('doctor_id')
                ->constrained('doctors')
                ->cascadeOnDelete();
            $table->foreignId('poli_id')
                ->constrained('polis')
                ->cascadeOnDelete();
            $table->unsignedTinyInteger('hari_ke');
            $table->string('nama_hari', 20);
            $table->string('jam_mulai', 10);
            $table->string('jam_selesai', 10);
            $table->enum('status', ['HADIR', 'CUTI', 'TUGAS_LUAR', 'DIGANTIKAN'])->default('HADIR');
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
