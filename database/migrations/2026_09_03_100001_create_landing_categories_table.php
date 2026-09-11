<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('icon_svg')->nullable(); // raw <svg>...</svg> markup
            $table->string('link')->default('#');
            $table->boolean('is_all')->default(false); // marks the "Semua Kategori" card
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_categories');
    }
};
