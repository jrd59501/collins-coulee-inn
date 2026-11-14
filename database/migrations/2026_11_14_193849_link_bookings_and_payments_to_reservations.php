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
        Schema::table('bookings', function (Blueprint $table) {
            // The user is on the reservation now, so bookings don't need it
            $table->dropConstrainedForeignId('user_id');
            $table->foreignId('reservation_id')->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('booking_id');

            // restrictOnDelete: a reservation with payments can't be deleted,
            // so money records are never lost
            $table->foreignId('reservation_id')->after('id')->constrained()->restrictOnDelete();

            // deposit, balance, fee, refund
            $table->string('type')->default('deposit')->after('amount');
            // stripe, cash, card
            $table->string('method')->default('stripe')->after('type');
            // Like "Late checkout" or "Rebooking fee"
            $table->string('note')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reservation_id');
            $table->dropColumn(['type', 'method', 'note']);
            $table->foreignId('booking_id')->after('id')->constrained()->cascadeOnDelete();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reservation_id');
            $table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
        });
    }
};
