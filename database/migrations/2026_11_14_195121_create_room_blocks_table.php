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
        Schema::create('room_blocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained()->cascadeOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->text('reason'); // like "Heater not working"

            // Which staff member blocked it. Kept even if their account is removed
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            // Filled in when it's fixed. Empty means still broken
            $table->timestamp('fixed_at')->nullable();
            $table->text('fixed_note')->nullable();
            $table->foreignId('fixed_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            $table->index(['room_id', 'start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_blocks');
    }
};
