<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absensi_pelayans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_keluarga_id')->constrained()->onDelete('cascade');
            $table->foreignId('role_pelayan_id')->constrained()->onDelete('cascade');
            $table->foreignId('event_id')->nullable()->constrained()->onDelete('cascade');
            $table->enum('tipe_kehadiran', ['Jumat', 'Sabtu', 'Event']);
            $table->date('tanggal');
            $table->time('jam');
            $table->enum('status', ['Hadir', 'Izin', 'Alpa']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_pelayans');
    }
};
