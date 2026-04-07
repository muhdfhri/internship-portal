<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pendaftaran_magangs', function (Blueprint $table) {
            // Tambahkan kolom cv dan transkrip_nilai setelah tanggal_selesai
            $table->string('cv')->nullable()->after('tanggal_selesai');
            $table->string('transkrip_nilai')->nullable()->after('cv');

            // Ubah surat_pengantar menjadi nullable (opsional)
            $table->string('surat_pengantar')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_magangs', function (Blueprint $table) {
            $table->dropColumn(['cv', 'transkrip_nilai']);
            $table->string('surat_pengantar')->nullable(false)->change();
        });
    }
};