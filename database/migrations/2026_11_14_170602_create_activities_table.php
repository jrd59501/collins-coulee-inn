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
        Schema::create('activities', function (Blueprint $table) {
            // Unique number for each activity, added automatically
            $table->id();

            // The activity's name, like "4 Wheeler Tour"
            $table->string('name');

            // What guests read about the activity. Can be left empty
            $table->text('description')->nullable();

            // Cost per person, with cents (like 75.00)
            $table->decimal('price_per_person', 8, 2);

            // When it's available, like "Fall", "Winter", or "Year-round"
            $table->string('season');

            // Turns the activity on or off on the site. Activities start on (true)
            $table->boolean('is_active')->default(true);

            // Adds created_at and updated_at
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
