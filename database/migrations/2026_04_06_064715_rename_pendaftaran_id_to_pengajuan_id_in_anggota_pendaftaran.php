<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Hapus foreign key constraint yang lama
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['pendaftaran_id']);
        });

        // Rename kolom pendaftaran_id menjadi pengajuan_id
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->renameColumn('pendaftaran_id', 'pengajuan_id');
        });

        // Tambahkan foreign key constraint baru ke pengajuan_magang
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->foreign('pengajuan_id')
                ->references('id')
                ->on('pengajuan_magang')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        // Hapus foreign key constraint
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->dropForeign(['pengajuan_id']);
        });

        // Rename kolom kembali ke pendaftaran_id
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->renameColumn('pengajuan_id', 'pendaftaran_id');
        });

        // Kembalikan foreign key ke pendaftaran_magangs
        Schema::table('anggota_pendaftaran', function (Blueprint $table) {
            $table->foreign('pendaftaran_id')
                ->references('id')
                ->on('pendaftaran_magangs')
                ->onDelete('cascade');
        });
    }
};