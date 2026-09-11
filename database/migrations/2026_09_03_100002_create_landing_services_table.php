<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_services', function (Blueprint $table) {
            $table->id();
            $table->string('category_name');
            $table->string('title');
            $table->string('provider_name');
            $table->string('provider_avatar_initial', 2)->nullable();
            $table->string('provider_avatar_image')->nullable(); // storage path, overrides initial
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->string('price_label')->default('Mulai');
            $table->string('price'); // e.g. "Rp 150.000" or "Rp 45.000 /m2"
            $table->string('image_path')->nullable(); // uploaded photo
            $table->string('image_gradient_class')->nullable(); // fallback css class e.g. img-gradient-1
            $table->string('link')->default('#');
            $table->unsignedInteger('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_services');
    }
};
