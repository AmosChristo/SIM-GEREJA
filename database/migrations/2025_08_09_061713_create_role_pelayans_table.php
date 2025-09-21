<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('role_pelayans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_role'); // contoh: Singer, Pemusik, Usher
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('role_pelayans');
    }
};
