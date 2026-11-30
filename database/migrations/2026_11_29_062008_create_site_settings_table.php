<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('nama', 150);
            $table->string('dinas', 150);
            $table->string('tagline', 255);
            $table->text('alamat');
            $table->string('telepon', 30);
            $table->string('telepon_darurat', 30);
            $table->string('whatsapp', 30);
            $table->string('email', 120);
            $table->string('kepala_puskesmas', 150);
            $table->string('maps_url', 255)->nullable();
            $table->enum('status_override', ['AUTO', 'FORCE_OPEN', 'FORCE_CLOSED'])->default('AUTO');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
