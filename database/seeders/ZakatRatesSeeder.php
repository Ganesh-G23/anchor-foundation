<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ZakatRatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('zakat_rates')->insert([
            'title' => 'Gold(22k)',
            'rate' => '150000',
        ]);

        DB::table('zakat_rates')->insert([
            'title' => 'Gold(24k)',
            'rate' => '200000',
        ]);

        DB::table('zakat_rates')->insert([
            'title' => 'Gold(18k)',
            'rate' => '120000',
        ]);

        DB::table('zakat_rates')->insert([
            'title' => 'Silver',
            'rate' => '10000',
        ]);
    }
}
