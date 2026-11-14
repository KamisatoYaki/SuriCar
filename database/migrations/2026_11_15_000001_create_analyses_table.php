<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('analyses', function (Blueprint $table) {
            $table->id();
            // Authenticated user who owns the analysis
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Uploaded vehicle image location
            $table->string('image_path');
            // Low, Medium, or Hard
            $table->string('severity')->nullable();
            // Dirt categories and detected locations
            $table->json('detections')->nullable();
            // AI prediction confidence
            $table->decimal('confidence', 8, 4)->nullable();
            // Processing status: pending, processing, completed, failed
            $table->string('status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analyses');
    }
};
