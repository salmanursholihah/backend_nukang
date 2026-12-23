<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Integrasi VA langsung ke BCA sudah dihapus (pembayaran VA sekarang lewat Midtrans).
 * Tabel virtual_accounts hanya dipakai oleh integrasi BCA tersebut.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('virtual_accounts');
    }

    public function down(): void
    {
        if (Schema::hasTable('virtual_accounts')) {
            return;
        }

        Schema::create('virtual_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->string('va_number', 30)->unique();
            $table->string('customer_name', 100);
            $table->string('customer_email', 150)->nullable();
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['PENDING', 'PAID', 'EXPIRED', 'FAILED'])->default('PENDING');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->json('bca_response')->nullable();
            $table->json('callback_payload')->nullable();
            $table->timestamps();

            $table->index(['va_number', 'status']);
            $table->index('order_id');
        });
    }
};
