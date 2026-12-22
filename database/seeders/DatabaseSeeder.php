<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       // 1. Tài khoản Admin Demo
        User::create([
            'name' => 'Quản Trị Viên',
            'email' => 'admin@tour.vn',
            'phone' => '0901234567',
            'role' => 'admin',
            'password' => Hash::make('admin123'),
        ]);

        // 2. Tài khoản Customer Demo
        User::create([
            'name' => 'Nguyễn Văn Khách',
            'email' => 'customer@tour.vn',
            'phone' => '0987654321',
            'role' => 'customer',
            'password' => Hash::make('customer123'),
        ]);

        // 3. Danh mục & Tour mẫu
        $cat1 = Category::create(['name' => 'Tour Miền Trung', 'slug' => 'tour-mien-trung']);
        $cat2 = Category::create(['name' => 'Tour Biển Đảo', 'slug' => 'tour-bien-dao']);

        Tour::create([
            'category_id' => $cat1->id,
            'title' => 'Đà Nẵng - Hội An - Bà Nà Hills 3N2Đ',
            'destination' => 'Đà Nẵng',
            'duration' => '3 Ngày 2 Đêm',
            'departure_date' => now()->addDays(10),
            'price' => 3590000,
            'available_slots' => 20,
            'description' => 'Khám phá thành phố đáng sống, phố cổ Hội An và cầu Vàng Bà Nà Hills.',
            'itinerary' => "Ngày 1: Đón sân bay - Ngũ Hành Sơn - Hội An.\nNgày 2: Bà Nà Hills - Cầu Vàng.\nNgày 3: Bán đảo Sơn Trà - Tiễn sân bay.",
        ]);

        Tour::create([
            'category_id' => $cat2->id,
            'title' => 'Phú Quốc - Đảo Ngọc Thiên Đường 4N3Đ',
            'destination' => 'Phú Quốc',
            'duration' => '4 Ngày 3 Đêm',
            'departure_date' => now()->addDays(15),
            'price' => 4890000,
            'available_slots' => 15,
            'description' => 'Trải nghiệm cáp treo Hòn Thơm, lặn ngắm san hô và chợ đêm Dinh Cậu.',
            'itinerary' => "Ngày 1: Grand World Phú Quốc.\nNgày 2: Tour 4 đảo - Cáp treo Hòn Thơm.\nNgày 3: VinWonders & Safari.\nNgày 4: Mua sắm đặc sản - Bay về.",
        ]);
    }
}
