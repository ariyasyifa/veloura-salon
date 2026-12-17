<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal', function (Blueprint $table) {
            $table->id('jadwal_id');

            $table->unsignedBigInteger('pegawai_id');
            $table->unsignedBigInteger('layanan_id');

            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('status', 30)->default('tersedia');

            $table->timestamps();

            $table->foreign('pegawai_id')
                ->references('pegawai_id')
                ->on('pegawai')
                ->cascadeOnDelete();

            $table->foreign('layanan_id')
                ->references('layanan_id')
                ->on('layanan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal');
    }
};