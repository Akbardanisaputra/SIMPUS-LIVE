<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->text('ringkasan');
            $table->longText('isi');
            $table->enum('kategori', ['UMUM', 'VAKSINASI', 'POSYANDU', 'JADWAL', 'DARURAT', 'EDUKASI', 'CKG'])->default('UMUM');
            $table->boolean('is_pinned')->default(false);
            $table->string('penulis', 120)->default('Tim Promkes Puskesmas Cimanggung');
            $table->timestamp('published_at')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
