<?php

namespace Database\Seeders;

use App\Models\EmergencyCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmergencyCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Medical Emergency',
                'description' => 'Medical Emergency',
            ],
            [
                'name' => 'Non-Medical Emergency',
                'description' => 'Non-Medical Emergency',
            ]
        ];

        foreach ($arr as $item) {
            EmergencyCategory::create($item);
        }
    }
}
