<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('referral_code', 12)->nullable()->unique()->after('id');
            $table->foreignId('referred_by')->nullable()->after('referral_code')
                ->constrained('users')->nullOnDelete();
        });

        Schema::create('referral_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('referred_id')->constrained('users')->cascadeOnDelete();
            // unique: satu order hanya menghasilkan satu komisi (aman dipanggil ulang)
            $table->unsignedBigInteger('order_id')->unique();
            $table->decimal('base_amount', 14, 2);
            $table->decimal('percent', 5, 2);
            $table->decimal('amount', 14, 2);
            $table->string('status', 16)->default('pending'); // pending | paid
            $table->timestamps();

            $table->index(['referrer_id', 'status']);
        });

        // Beri kode ke akun lama.
        DB::table('users')->whereNull('referral_code')->chunkById(500, function ($users) {
            foreach ($users as $u) {
                do {
                    $code = strtoupper(Str::random(7));
                } while (DB::table('users')->where('referral_code', $code)->exists());
                DB::table('users')->where('id', $u->id)->update(['referral_code' => $code]);
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('referral_commissions');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by');
            $table->dropColumn('referral_code');
        });
    }
};
