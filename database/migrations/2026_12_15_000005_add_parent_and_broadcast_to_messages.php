<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                if (!Schema::hasColumn('messages', 'parent_id')) {
                    $table->foreignId('parent_id')->nullable()->after('id')->constrained('messages')->cascadeOnDelete();
                }
                if (!Schema::hasColumn('messages', 'is_broadcast')) {
                    $table->boolean('is_broadcast')->default(false)->after('type');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('messages')) {
            Schema::table('messages', function (Blueprint $table) {
                if (Schema::hasColumn('messages', 'parent_id')) {
                    $table->dropConstrainedForeignId('parent_id');
                }
                if (Schema::hasColumn('messages', 'is_broadcast')) {
                    $table->dropColumn('is_broadcast');
                }
            });
        }
    }
};
