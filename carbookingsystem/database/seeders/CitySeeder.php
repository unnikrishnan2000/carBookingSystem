<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('cities')->insert([
            [
                'name' => 'Kochi',
                'state' => 'Kerala',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Bangalore',
                'state' => 'Karnataka',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Chennai',
                'state' => 'Tamil Nadu',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
