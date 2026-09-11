<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('button_text')->default('Klaim Promo');
            $table->string('button_link')->default('#');
            $table->enum('text_theme', ['dark', 'light'])->default('dark'); // light = white text
            $table->enum('button_theme', ['dark', 'primary'])->default('dark');
            $table->string('background_class')->nullable(); // e.g. slide-1..slide-4 for CSS gradient
            $table->string('background_image')->nullable(); // uploaded image, overrides class
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_promos');
    }
};
