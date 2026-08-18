<?php

namespace Database\Seeders;

use App\Models\EntityType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EntityTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Individual',
                'status' => 1,
            ],
            [
                'name' => 'Non-Individual (Donation Based)',
                'status' => 1,
            ],
            [
                'name' => 'Non-Individual (Business-Based)',
                'status' => 1,
            ],
        ];

        EntityType::truncate();

        foreach ($arr as $item) {
            EntityType::create($item);
        }
    }
}
