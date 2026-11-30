<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('operational_hours', function (Blueprint $table): void {
            $table->id();
            $table->unsignedTinyInteger('hari_ke')->unique();
            $table->string('nama_hari', 20);
            $table->string('loket_buka', 10);
            $table->string('loket_tutup', 10);
            $table->string('layanan_buka', 10);
            $table->string('layanan_tutup', 10);
            $table->boolean('is_closed')->default(false);
            $table->boolean('is_ugd_24h')->default(true);
            $table->string('catatan', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('operational_hours');
    }
};
