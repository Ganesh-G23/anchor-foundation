<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DocumentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Aadhaar Card',
                'description' => 'Aadhaar Card',
                'status' => 1,
            ],
            [
                'name' => 'PAN Card',
                'description' => 'PAN Card',
                'status' => 1,
            ],
            [
                'name' => 'Voter ID',
                'description' => 'Voter ID',
                'status' => 1,
            ],
            [
                'name' => 'Driving License',
                'description' => 'Driving License',
                'status' => 1,
            ],
            [
                'name' => 'Passport',
                'description' => 'Passport',
                'status' => 1,
            ],
        ];

        foreach ($arr as $item) {
            DocumentType::create($item);
        }
    }
}
