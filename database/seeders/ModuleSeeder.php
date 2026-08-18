<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'User Management',
                'slug' => 'user-management',
                'status' => 1,
            ],
        ];

        foreach ($arr as $item) {
            Module::create($item);
        }
    }
}
