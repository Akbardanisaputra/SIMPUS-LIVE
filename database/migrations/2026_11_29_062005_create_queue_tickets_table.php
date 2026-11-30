<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_tickets', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor_antrean', 30);
            $table->string('nik', 16);
            $table->string('nama_pasien', 150);
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->string('no_hp', 25);
            $table->text('alamat')->nullable();
            $table->foreignId('poli_id')
                ->constrained('polis')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->enum('jenis_pasien', ['BPJS', 'UMUM'])->default('BPJS');
            $table->string('no_bpjs', 30)->nullable();
            $table->text('keluhan')->nullable();
            $table->enum('status', ['MENUNGGU', 'DIPANGGIL', 'SELESAI', 'BATAL'])->default('MENUNGGU');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['tanggal_kunjungan', 'poli_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_tickets');
    }
};
