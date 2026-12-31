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
        Schema::create('fuel_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained('vehicles')->cascadeOnDelete();
            $table->date('log_date')->index();
            $table->unsignedInteger('odometer_reading');
            $table->unsignedInteger('previous_odometer')->nullable();
            $table->decimal('fuel_quantity', 8, 2);
            $table->decimal('price_per_unit', 8, 2);
            $table->decimal('total_cost', 10, 2);
            $table->string('fuel_type', 30);
            $table->string('fuel_station', 120)->nullable();
            $table->boolean('is_full_tank')->default(true);
            $table->string('driver_name', 100)->nullable();
            $table->string('receipt_number', 60)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fuel_logs');
    }
};
