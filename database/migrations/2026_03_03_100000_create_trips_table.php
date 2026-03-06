<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trips', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('title');
            $table->text('description')->nullable();
            $table->json('preferences');
            $table->json('conversation')->nullable();
            $table->json('itinerary')->nullable();
            $table->smallInteger('duration_days')->default(1);
            $table->decimal('estimated_budget', 12, 2)->nullable();
            $table->string('session_id')->nullable()->index();
            $table->string('status')->default('draft');
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trips');
    }
};
