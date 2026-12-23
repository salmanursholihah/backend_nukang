<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('partner_earnings', 'type')) {
            Schema::table('partner_earnings', function (Blueprint $table) {
                // order = pendapatan pekerjaan, tip = tip dari customer (100% ke tukang)
                $table->string('type', 20)->default('order')->after('order_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('partner_earnings', 'type')) {
            Schema::table('partner_earnings', function (Blueprint $table) {
                $table->dropColumn('type');
            });
        }
    }
};
