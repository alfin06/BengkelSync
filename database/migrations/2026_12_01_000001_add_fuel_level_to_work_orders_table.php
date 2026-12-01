<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fuel at check-in in eighths of the tank, like a car gauge: 0 = E … 8 = F.
        // Empty when not recorded (optional; older work orders have none).
        Schema::table('work_orders', function (Blueprint $table) {
            $table->unsignedTinyInteger('fuel_level')->nullable()->after('odometer_in');
        });
    }

    public function down(): void
    {
        Schema::table('work_orders', fn (Blueprint $table) => $table->dropColumn('fuel_level'));
    }
};
