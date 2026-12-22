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
        Schema::create('tours', function (Blueprint $table) {
           $table->id();
        $table->foreignId('category_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->string('destination'); // Điểm đến: Đà Nẵng, Phú Quốc...
        $table->string('duration');    // Thời lượng: 3 Ngày 2 Đêm
        $table->date('departure_date'); // Ngày khởi hành
        $table->decimal('price', 12, 0); // Giá / 1 khách
        $table->integer('available_slots'); // Số chỗ còn trống (tương ứng tồn kho)
        $table->string('image')->nullable();
        $table->text('description');
        $table->longText('itinerary')->nullable(); // Lịch trình chi tiết
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
