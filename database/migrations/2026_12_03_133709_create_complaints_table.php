<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number')->unique(); // Contoh: TIK-2026-004
            $table->string('title');
            $table->string('order_number');
            $table->string('reporter_name');
            $table->string('partner_name');
            $table->text('message');
            $table->string('attachments')->nullable();
            $table->string('order_status_note')->default('Dalam Investigasi');
            $table->text('resolution_note')->nullable();
            // Status komplain: open, reprint_ordered, resolved
            $table->string('status')->default('open');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }
};
