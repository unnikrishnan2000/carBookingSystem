<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CarSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cars')->insert([
            [
                'name' => 'Innova',
                'brand' => 'Toyota',
                'model' => 'Crysta',
                'city_id' => 1,
                'price_per_day' => 4500,
                'availability_status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Swift',
                'brand' => 'Maruti',
                'model' => 'VXI',
                'city_id' => 1,
                'price_per_day' => 2500,
                'availability_status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'i20',
                'brand' => 'Hyundai',
                'model' => 'Sportz',
                'city_id' => 2,
                'price_per_day' => 3000,
                'availability_status' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
