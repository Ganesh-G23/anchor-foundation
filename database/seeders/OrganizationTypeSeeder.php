<?php

namespace Database\Seeders;

use App\Models\OrganizationType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Individual',
                'entity_type_id' => 1,
                'status' => 1,
            ],
            [
                'name' => 'Trust',
                'entity_type_id' => 2,
                'status' => 1,
            ],
            [
                'name' => 'Society',
                'entity_type_id' => 2,
                'status' => 1,
            ],
            [
                'name' => 'Section 8 Company',
                'entity_type_id' => 2,
                'status' => 1,
            ],
            [
                'name' => 'NGO',
                'entity_type_id' => 2,
                'status' => 1,
            ],
            [
                'name' => 'Proprietorship Firm',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Partnership Firm',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Private Limited Company',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'One Person Company',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Limited Liability Partnership',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Public Limited Company',
                'entity_type_id' => 3,
                'status' => 1,
            ],
            [
                'name' => 'Other',
                'entity_type_id' => 3,
                'status' => 1,
            ],
        ];

        OrganizationType::query()->delete();

        foreach ($arr as $item) {
            OrganizationType::create($item);
        }
    }
}
