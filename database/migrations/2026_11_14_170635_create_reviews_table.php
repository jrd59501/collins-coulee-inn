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
        Schema::create('reviews', function (Blueprint $table) {
            // Unique number for each review
            $table->id();

            // WHO wrote it: links to the users table
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // WHICH ACTIVITY it's about: links to the activities table
            $table->foreignId('activity_id')->constrained()->cascadeOnDelete();

            // STAR RATING from 1 to 5
            $table->unsignedTinyInteger('rating');

            // WHAT THEY SAID
            $table->text('body');

            // Adds created_at and updated_at
            $table->timestamps();

            // One review per person per activity.
            // The database will refuse a second one for the same pair
            $table->unique(['user_id', 'activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
