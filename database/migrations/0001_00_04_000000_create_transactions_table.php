<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->onUpdate('cascade')->onDelete('cascade');
            $table->date('tgl_transaksi');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->enum('metode_pembayaran', ['cash', 'debit', 'credit_card', 'transfer', 'qris'])->default('cash');
            $table->enum('status_pembayaran', ['pending', 'paid', 'partial', 'refunded'])->default('pending');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
