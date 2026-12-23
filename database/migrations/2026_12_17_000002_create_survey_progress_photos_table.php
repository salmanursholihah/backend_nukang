<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('survey_progress_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_progress_report_id')
                ->constrained('survey_progress_reports')
                ->cascadeOnDelete();
            $table->string('photo_path');
            $table->string('photo_url');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_progress_photos');
    }
};
