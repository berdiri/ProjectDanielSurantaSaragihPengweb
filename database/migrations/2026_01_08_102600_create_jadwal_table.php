<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id();
            $table->string('kode_jadwal')->unique();

            $table->foreignId('id_matakuliah')
                  ->constrained('matakuliah')
                  ->cascadeOnDelete();

            $table->foreignId('id_dosen')
                  ->constrained('dosen')
                  ->cascadeOnDelete();

            $table->string('hari');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('ruangan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};
