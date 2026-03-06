<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trip_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // DP-BOOK-XXXXX
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();

            // Customer details
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->unsignedSmallInteger('number_of_travelers')->default(1);
            $table->date('preferred_start_date')->nullable();
            $table->date('preferred_end_date')->nullable();
            $table->text('special_requests')->nullable();

            // Pricing
            $table->decimal('subtotal', 12, 2); // AI-estimated trip cost
            $table->decimal('service_fee', 12, 2)->default(0); // Our commission/markup
            $table->decimal('total_amount', 12, 2); // subtotal + service_fee
            $table->string('currency', 3)->default('KES');

            // Booking workflow
            $table->string('status')->default('pending'); // pending, confirmed, deposit_paid, fully_paid, completed, cancelled, refunded
            $table->string('payment_method')->nullable(); // mpesa, bank_transfer, card
            $table->string('payment_reference')->nullable(); // M-Pesa confirmation code etc
            $table->decimal('amount_paid', 12, 2)->default(0);

            // Admin
            $table->text('admin_notes')->nullable();
            $table->string('assigned_to')->nullable(); // Staff member handling booking

            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
            $table->index('customer_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trip_bookings');
    }
};
