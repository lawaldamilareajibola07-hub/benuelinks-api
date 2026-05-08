<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('state');
            $table->string('city');
            $table->text('address');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->unsignedBigInteger('manager_id')->nullable(); // no FK constraint yet
            $table->string('opening_time')->default('05:00');
            $table->string('closing_time')->default('20:00');
            $table->boolean('is_active')->default(true);
            $table->string('image')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};