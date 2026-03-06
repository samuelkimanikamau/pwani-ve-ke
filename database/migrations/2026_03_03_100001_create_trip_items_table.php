<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->smallInteger('day_number');
            $table->smallInteger('sort_order')->default(0);
            $table->string('type');
            $table->nullableMorphs('itemable');
            $table->string('title');
            $table->text('notes')->nullable();
            $table->string('time_slot')->nullable();
            $table->decimal('estimated_cost', 10, 2)->nullable();
            $table->string('county_name')->nullable();
            $table->string('image_url')->nullable();
            $table->string('booking_url')->nullable();
            $table->string('detail_url')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_items');
    }
};
