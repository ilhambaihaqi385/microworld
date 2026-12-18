<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('model_3d_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('web_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hero_badge')->default('Aplikasi AR Edukasi Mikroorganisme');
            $table->string('hero_title')->default('MicroWorld AR — Aplikasi 3D Interaktif Mikroorganisme');
            $table->text('hero_subtitle')->nullable();
            $table->string('download_url')->nullable();
            $table->text('about_text')->nullable();
            $table->text('install_guide')->nullable();
            $table->text('usage_guide')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('web_settings');
    }
};
