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
        Schema::create('rooms', function (Blueprint $table) {
            // Unique number for each room, added automatically (1, 2, 3...)
            $table->id();

            // The room's name, like "Room 101" or a suite's special name
            $table->string('name');

            // What kind of room it is: "basic" or "suite"
            $table->string('type');

            // How many beds the room has (1 or 2)
            $table->unsignedTinyInteger('beds');

            // The most people who can stay in the room
            $table->unsignedTinyInteger('max_guests');

            // Cost for one night, with cents (like 140.00)
            $table->decimal('price_per_night', 8, 2);

            // What guests read about the room. nullable() means it can be left empty
            $table->text('description')->nullable();

            // Turns the room on or off for booking. Rooms start on (true)
            $table->boolean('is_active')->default(true);

            // Adds created_at and updated_at, so we know when a room was added or changed
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
