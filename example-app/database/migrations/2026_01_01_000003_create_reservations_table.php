<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->cascadeOnDelete();
            $table->foreignId('computer_id')->constrained('computers')->cascadeOnDelete();
            $table->string('start_time');
            $table->string('end_time');
            $table->string('pricing_type')->default('HOURLY'); // HOURLY, PACKAGE, MEMBER
            $table->integer('total_price')->default(0);
            $table->string('status')->default('CONFIRMED'); // PENDING, CONFIRMED, CANCELLED, EXPIRED, COMPLETED
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
