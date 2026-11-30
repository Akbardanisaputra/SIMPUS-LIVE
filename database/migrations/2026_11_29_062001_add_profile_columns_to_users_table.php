<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('nip', 40)->nullable()->after('email');
            $table->string('no_hp', 25)->nullable()->after('nip');
            $table->text('alamat')->nullable()->after('no_hp');
            $table->boolean('is_active')->default(true)->after('alamat');
            $table->string('google_id')->nullable()->unique()->after('is_active');
            $table->string('avatar')->nullable()->after('google_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['google_id']);
            $table->dropColumn([
                'nip',
                'no_hp',
                'alamat',
                'is_active',
                'google_id',
                'avatar',
            ]);
        });
    }
};
