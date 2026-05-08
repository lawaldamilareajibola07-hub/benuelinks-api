<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('plate_number')->unique();
            $table->string('name');
            $table->enum('type', [
                'luxury_coach',
                'standard_bus',
                'minibus',
                'saloon',
                'suv'
            ]);
            $table->integer('capacity');
            $table->string('color')->nullable();
            $table->year('year')->nullable();
            $table->string('model')->nullable();
            $table->enum('status', [
                'available',
                'on_trip',
                'maintenance',
                'retired'
            ])->default('available');
            $table->date('last_service_date')->nullable();
            $table->date('next_service_date')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};