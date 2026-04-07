<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('internship_requirements', function (Blueprint $table) {
            // Kolom 'posisi' setelah id
            $table->string('posisi')->nullable()->after('id')->comment('Posisi yang dibutuhkan');

            // Kolom 'jurusan' setelah quota
            $table->string('jurusan')->nullable()->after('quota')->comment('Jurusan yang dibutuhkan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('internship_requirements', function (Blueprint $table) {
            $table->dropColumn(['posisi', 'jurusan']);
        });
    }
};