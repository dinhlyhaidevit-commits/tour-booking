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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
        $table->string('booking_code')->unique(); // VD: TOUR-20260001
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('tour_id')->constrained()->onDelete('cascade');
        $table->integer('guests_count'); // Số lượng khách đặt
        $table->decimal('total_price', 12, 0);
        $table->string('customer_name');
        $table->string('customer_phone');
        $table->text('note')->nullable();
        $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled'])->default('pending');
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
