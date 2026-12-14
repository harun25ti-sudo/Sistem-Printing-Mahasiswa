<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // Contoh: ORD-2026-018
            $table->string('file_name');
            $table->string('print_specs'); // Contoh: A4 · Hitam putih · 2 salinan
            $table->string('buyer_name');
            $table->string('partner_name');
            $table->integer('total_amount');
            // Status pesanan: menunggu_bayar, menunggu_mitra, sedang_dicetak, siap_diantar, selesai, dibatalkan
            $table->string('status')->default('menunggu_bayar');
            // Data Pembayaran
            $table->string('payment_method')->nullable();
            $table->string('sender_account')->nullable();
            $table->string('payment_proof')->nullable();
            $table->timestamp('payment_uploaded_at')->nullable();
            // Status pembayaran: pending, verified, rejected
            $table->string('payment_status')->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
