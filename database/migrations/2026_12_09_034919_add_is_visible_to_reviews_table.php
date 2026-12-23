<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reviews') || Schema::hasColumn('reviews', 'is_visible')) {
            return;
        }

        Schema::table('reviews', function (Blueprint $table) {
            $table->boolean('is_visible')->default(true);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('reviews') && Schema::hasColumn('reviews', 'is_visible')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropColumn('is_visible');
            });
        }
    }
};
