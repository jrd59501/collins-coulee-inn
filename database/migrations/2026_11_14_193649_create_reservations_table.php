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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Who booked. Can be empty for walk-ins who don't have an account
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Guest info, saved on every reservation so the desk can contact them
            $table->string('guest_name');
            $table->string('guest_phone')->nullable();
            $table->string('guest_email')->nullable();

            // Money. Worked out by the server, never sent from a form
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('deposit', 10, 2)->default(0);

            // pending, confirmed, checked_in, checked_out, cancelled, no_show, expired
            $table->string('status')->default('pending');

            // When an unpaid hold runs out (30 minutes after booking)
            $table->timestamp('expires_at')->nullable();

            // Staff notes, like "Left voicemail"
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
