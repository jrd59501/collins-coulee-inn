<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Extra things added to a bill, like early check-in or a rebooking fee
        Schema::create('charges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
            $table->string('description'); // like "Early check-in"
            $table->decimal('amount', 8, 2);
            // Which staff member added it
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('reservations', function (Blueprint $table) {
            // A rebooked no-show. If they cancel this one, the inn keeps the deposit
            $table->boolean('keeps_deposit')->default(false)->after('status');
            // The no-show reservation this one replaced
            $table->foreignId('rebooked_from_id')->nullable()->after('keeps_deposit')->constrained('reservations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rebooked_from_id');
            $table->dropColumn('keeps_deposit');
        });

        Schema::dropIfExists('charges');
    }
};
