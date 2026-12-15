<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'courier_id')) {
                    $table->foreignId('courier_id')->nullable()->after('partner_name')->constrained('users')->nullOnDelete();
                }
                if (!Schema::hasColumn('orders', 'courier_name')) {
                    $table->string('courier_name')->nullable()->after('courier_id');
                }
                if (!Schema::hasColumn('orders', 'buyer_confirmed_at')) {
                    $table->timestamp('buyer_confirmed_at')->nullable()->after('delivery_proof');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'courier_id')) {
                    $table->dropConstrainedForeignId('courier_id');
                }
                if (Schema::hasColumn('orders', 'courier_name')) {
                    $table->dropColumn('courier_name');
                }
                if (Schema::hasColumn('orders', 'buyer_confirmed_at')) {
                    $table->dropColumn('buyer_confirmed_at');
                }
            });
        }
    }
};
