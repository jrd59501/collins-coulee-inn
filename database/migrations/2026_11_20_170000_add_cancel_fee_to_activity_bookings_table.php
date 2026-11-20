<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_bookings', function (Blueprint $table) {
            // Money the inn kept for a late cancel. 0 if it was free
            $table->decimal('cancel_fee', 8, 2)->default(0)->after('total_price');
        });
    }

    public function down(): void
    {
        Schema::table('activity_bookings', function (Blueprint $table) {
            $table->dropColumn('cancel_fee');
        });
    }
};
