<?php

namespace Database\Seeders;

use App\Models\CauseCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CauseCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Education',
                'description' => 'Education',
            ],
            [
                'name' => 'Health',
                'description' => 'Health',
            ],
            [
                'name' => 'Environment',
                'description' => 'Environment',
            ],
            [
                'name' => 'Animal Welfare',
                'description' => 'Animal Welfare',
            ],
            [
                'name' => 'Social Welfare',
                'description' => 'Social Welfare',
            ],
        ];

        foreach ($categories as $category) {
            CauseCategory::create($category);
        }
    }
}
