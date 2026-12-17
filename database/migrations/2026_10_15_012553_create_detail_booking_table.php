<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_booking', function (Blueprint $table) {
            $table->id('detail_id');

            $table->unsignedBigInteger('booking_id');
            $table->unsignedBigInteger('layanan_id');

            $table->decimal('harga', 12, 2);

            $table->timestamps();

            $table->foreign('booking_id')
                ->references('booking_id')
                ->on('booking')
                ->cascadeOnDelete();

            $table->foreign('layanan_id')
                ->references('layanan_id')
                ->on('layanan')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_booking');
    }
};