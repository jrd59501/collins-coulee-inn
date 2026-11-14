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
        Schema::create('payments', function (Blueprint $table) {
            // Unique number for each payment
            $table->id();

            // WHICH BOOKING: links to a row in the bookings table
            $table->foreignId('booking_id')->constrained()->cascadeOnDelete();

            // HOW MUCH was charged, with cents
            $table->decimal('amount', 8, 2);

            // STRIPE'S ID for this checkout (starts with "cs_").
            // unique() means two payments can never share the same Stripe ID
            $table->string('stripe_session_id')->unique()->nullable();

            // STATUS: "pending", "paid", or "failed". Starts as pending
            $table->string('status')->default('pending');

            // Adds created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
