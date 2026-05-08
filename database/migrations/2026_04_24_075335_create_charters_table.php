<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('charters', function (Blueprint $table) {
            $table->id();
            $table->string('charter_reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('driver_id')->nullable()->constrained()->nullOnDelete();
            $table->string('client_name');
            $table->string('client_phone', 20);
            $table->string('client_email')->nullable();
            $table->string('organization')->nullable();
            $table->text('pickup_location');
            $table->text('destination');
            $table->dateTime('departure_date');
            $table->integer('duration_hours');
            $table->integer('passenger_count');
            $table->string('purpose')->nullable();
            $table->enum('vehicle_type', [
                'luxury_coach',
                'standard_bus',
                'minibus',
                'saloon',
                'suv'
            ]);
            $table->decimal('quoted_amount', 10, 2)->nullable();
            $table->decimal('deposit_amount', 10, 2)->nullable();
            $table->enum('status', [
                'pending',
                'approved',
                'rejected',
                'in_progress',
                'completed',
                'cancelled'
            ])->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('lpo_required')->default(false);
            $table->string('lpo_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('charters');
    }
};