<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_reference')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('trip_id')->constrained()->cascadeOnDelete();
            $table->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $table->string('passenger_name');
            $table->string('passenger_phone', 20);
            $table->string('passenger_email')->nullable();
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_phone', 20)->nullable();
            $table->enum('id_type', [
                'nin',
                'voters_card',
                'passport',
                'drivers_license'
            ])->nullable();
            $table->string('id_number')->nullable();
            $table->integer('seats_booked')->default(1);
            $table->json('seat_numbers')->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', [
                'pending',
                'confirmed',
                'cancelled',
                'refunded',
                'completed'
            ])->default('pending');
            $table->enum('booking_type', [
                'online',
                'walk_in'
            ])->default('online');
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancellation_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};