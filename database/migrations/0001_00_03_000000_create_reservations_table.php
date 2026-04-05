<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi')->unique();
            $table->foreignId('user_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->foreignId('room_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->string('nama_tamu');
            $table->string('no_telepon')->nullable();
            $table->string('email_tamu')->nullable();
            $table->string('no_identitas')->nullable();
            $table->enum('segmen', ['walk_in', 'phone', 'online', 'corporate', 'travel_agent'])->default('walk_in');
            $table->date('tgl_checkin');
            $table->date('tgl_checkout');
            $table->integer('jumlah_tamu')->default(1);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('status_reservasi', ['pending', 'confirmed', 'in_house', 'checked_out', 'cancelled'])->default('pending');
            $table->text('permintaan_khusus')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->timestamps();

            $table->index(['tgl_checkin', 'tgl_checkout']);
            $table->index('status_reservasi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
