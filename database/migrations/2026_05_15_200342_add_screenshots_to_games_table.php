<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // Додаємо три текстові колонки, які можуть бути порожніми (nullable)
            $table->string('screenshot1')->nullable()->after('cover_image');
            $table->string('screenshot2')->nullable()->after('screenshot1');
            $table->string('screenshot3')->nullable()->after('screenshot2');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // Видаляємо колонки, якщо доведеться відкотити міграцію
            $table->dropColumn(['screenshot1', 'screenshot2', 'screenshot3']);
        });
    }
};