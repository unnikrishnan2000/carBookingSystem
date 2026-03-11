<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          DB::table('bookings')->insert([
            [
                'user_id' => 1,
                'car_id' => 1,
                'start_date' => '2026-03-15',
                'end_date' => '2026-03-18',
                'total_price' => 18000,
                'status' => 'confirmed',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 2,
                'car_id' => 2,
                'start_date' => '2026-03-20',
                'end_date' => '2026-03-22',
                'total_price' => 7500,
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
