<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id('booking_id');

            $table->unsignedBigInteger('customer_id');
            $table->unsignedBigInteger('pegawai_id');

            $table->date('tanggal_booking');
            $table->time('jam_booking');
            $table->string('status', 30)->default('menunggu');
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->foreign('customer_id')
                ->references('customer_id')
                ->on('customers')
                ->cascadeOnDelete();

            $table->foreign('pegawai_id')
                ->references('pegawai_id')
                ->on('pegawai')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};