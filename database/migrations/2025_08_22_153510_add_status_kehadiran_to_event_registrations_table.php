<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
            $table->enum('status_kehadiran', ['belum', 'hadir'])
                ->default('belum')
                ->after('kode_pendaftaran');
        });
    }

    public function down(): void
    {
        Schema::table('event_registrations', function (Blueprint $table) {
        $table->string('status_kehadiran')->nullable()->default('belum');
        });
    }
};
