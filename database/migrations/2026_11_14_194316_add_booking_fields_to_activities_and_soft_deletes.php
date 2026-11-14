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
        Schema::table('activities', function (Blueprint $table) {
            $table->boolean('book_online')->default(false)->after('season');
            $table->string('contact_phone')->nullable()->after('book_online');
            $table->unsignedTinyInteger('capacity')->nullable()->after('contact_phone');
            $table->unsignedSmallInteger('duration_minutes')->nullable()->after('capacity');
            // A list of times saved as JSON, like ["09:00", "13:00"]
            $table->json('start_times')->nullable()->after('duration_minutes');

            // Adds a deleted_at column. Filled in = in the trash
            $table->softDeletes();
        });

        Schema::table('reviews', function (Blueprint $table) {
            $table->softDeletes();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });

        Schema::table('activities', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn(['book_online', 'contact_phone', 'capacity', 'duration_minutes', 'start_times']);
        });
    }
};
