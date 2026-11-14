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
        Schema::create('bookings', function (Blueprint $table) {
            // Unique number for each booking
            $table->id();

            // WHO: links to a row in the users table.
            // constrained() makes sure the user actually exists.
            // cascadeOnDelete() deletes their bookings if the user deletes their account
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // WHICH ROOM: links to a row in the rooms table
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();

            // WHEN: the first night and the day they leave
            $table->date('check_in');
            $table->date('check_out');

            // HOW MANY PEOPLE
            $table->unsignedTinyInteger('guests');

            // HOW MUCH: price per night times number of nights, figured out on the server
            $table->decimal('total_price', 8, 2);

            // WHAT STATE: "pending" (waiting for payment), "paid", or "canceled"
            // Every booking starts as pending
            $table->string('status')->default('pending');

            // Adds created_at and updated_at
            $table->timestamps();

            // Makes it faster to look up a room's bookings by date,
            // which we do every time we check for double bookings
            $table->index(['room_id', 'check_in', 'check_out']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
