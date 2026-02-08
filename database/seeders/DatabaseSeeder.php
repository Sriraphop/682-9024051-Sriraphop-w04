<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Communities
        DB::table('communities')->insert([
            [
                'name' => 'Baan Mae Kampong',
                'lat' => 18.8654,
                'long' => 99.3512,
                'district' => 'Mae On',
                'province' => 'Chiang Mai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amphawa Floating Market',
                'lat' => 13.4258,
                'long' => 99.9554,
                'district' => 'Amphawa',
                'province' => 'Samut Songkhram',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                 'name' => 'Koh Kret', 
                 'lat' => 13.9126, 
                 'long' => 100.4900, 
                 'district' => 'Pak Kret', 
                 'province' => 'Nonthaburi',
                 'created_at' => now(),
                 'updated_at' => now(),
            ]
        ]);

        // Seed Activities
        DB::table('activities')->insert([
            ['name' => 'Hiking', 'date' => '2025-11-15', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Boat Tour', 'date' => '2025-11-20', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Pottery Making', 'date' => '2025-12-05', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
