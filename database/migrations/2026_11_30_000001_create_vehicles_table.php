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
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 30)->unique();
            $table->string('make', 80);
            $table->string('model', 80);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('vehicle_type', 40)->default('Car');
            $table->string('fuel_type', 30)->default('Petrol');
            $table->decimal('tank_capacity', 8, 2)->nullable();
            $table->string('status', 30)->default('Active');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
