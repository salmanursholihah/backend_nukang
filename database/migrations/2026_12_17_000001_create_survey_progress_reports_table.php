<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_progress_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_request_id')->constrained('survey_requests')->cascadeOnDelete();
            $table->foreignId('tukang_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('percent')->default(0);
            $table->text('notes')->nullable();
            $table->dateTime('reported_at')->nullable();
            $table->timestamps();

            $table->index(['survey_request_id', 'reported_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_progress_reports');
    }
};
