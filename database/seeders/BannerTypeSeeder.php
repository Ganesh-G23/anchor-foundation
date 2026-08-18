<?php

namespace Database\Seeders;

use App\Models\BannerType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BannerTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Desktop Banner',
                'code' => 'DESKTOP_BANNER',
            ],
            [
                'name' => 'Mobile Banner',
                'code' => 'MOBILE_BANNER',
            ],
        ];

        BannerType::query()->delete();

        foreach ($arr as $item) {
            BannerType::create($item);
        }
    }
}
