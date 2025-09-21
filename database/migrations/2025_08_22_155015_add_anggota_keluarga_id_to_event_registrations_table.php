<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            // Ubah jemaat_id menjadi nullable
            $table->unsignedBigInteger('jemaat_id')->nullable()->change();

            // Tambahkan kolom anggota_keluarga_id setelah jemaat_id
            $table->unsignedBigInteger('anggota_keluarga_id')->nullable()->after('jemaat_id');

            // Tambahkan foreign key agar relasi terjaga
            $table->foreign('anggota_keluarga_id')
                ->references('id')
                ->on('anggota_keluargas')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            // Hapus foreign key dan kolom anggota_keluarga_id
            $table->dropForeign(['anggota_keluarga_id']);
            $table->dropColumn('anggota_keluarga_id');

            // Balikkan jemaat_id supaya NOT NULL lagi (jika sebelumnya wajib)
            $table->unsignedBigInteger('jemaat_id')->nullable(false)->change();
        });
    }
};
