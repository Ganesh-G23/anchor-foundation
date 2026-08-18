<?php

namespace Database\Seeders;

use App\Models\EntityRegistrationStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EntityRegistrationStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Pending',
                'code' => 'pending',
                'color' => '#FFC107',
                'color_class' => 'warning',
                'status' => 1,
            ],
            [
                'name' => 'In Review',
                'code' => 'in_review',
                'color' => '#FF9800',
                'color_class' => 'warning',
                'status' => 1,
            ],
            [
                'name' => 'Approved',
                'code' => 'approved',
                'color' => '#4CAF50',
                'color_class' => 'success',
                'status' => 1,
            ],
            [
                'name' => 'Rejected',
                'code' => 'rejected',
                'color' => '#F44336',
                'color_class' => 'danger',
                'status' => 1,
            ],
            [
                'name' => 'Update Required',
                'code' => 'update_required',
                'color' => '#FF9800',
                'color_class' => 'warning',
                'status' => 1,
            ],
        ];

        EntityRegistrationStatus::truncate();

        foreach ($arr as $item) {
            EntityRegistrationStatus::create($item);
        }
    }
}
