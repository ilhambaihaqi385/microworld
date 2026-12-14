<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections_3d', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('slug', 140)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('microorganisms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_3d_id')->constrained('collections_3d')->cascadeOnDelete();
            $table->string('code', 50)->nullable();
            $table->string('name', 150);
            $table->string('category', 100);
            $table->string('marker_key', 150)->unique();
            $table->text('summary')->nullable();
            $table->text('morphology')->nullable();
            $table->string('classification', 150)->nullable();
            $table->text('role_or_impact')->nullable();
            $table->string('photo_3d_path')->nullable();
            $table->unsignedInteger('exp_reward')->default(25);
            $table->timestamps();
        });

        Schema::create('user_collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('microorganism_id')->constrained('microorganisms')->cascadeOnDelete();
            $table->boolean('is_completed')->default(true);
            $table->unsignedInteger('scan_count')->default(1);
            $table->timestamp('first_scanned_at')->nullable();
            $table->timestamp('last_scanned_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'microorganism_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_collections');
        Schema::dropIfExists('microorganisms');
        Schema::dropIfExists('collections_3d');
    }
};