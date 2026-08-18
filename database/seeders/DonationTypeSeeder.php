<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DonationTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('donation_types')->insert([
            'name' => 'Causes',
            'slug' => 'causes',
        ]);

        DB::table('donation_types')->insert([
            'name' => 'Initiatives',
            'slug' => 'initiatives',
        ]);

        DB::table('donation_types')->insert([
            'name' => 'Projects',
            'slug' => 'projects',
        ]);

        DB::table('donation_types')->insert([
            'name' => 'Events',
            'slug' => 'events',
        ]);

        DB::table('donation_types')->insert([
            'name' => 'Donation Campaign',
            'slug' => 'donation-campaign',
        ]);

        DB::table('donation_types')->insert([
            'name' => '1Rs Donation',
            'slug' => '1rs-donation',
        ]);

        DB::table('donation_types')->insert([
            'name' => '30Rs Donation',
            'slug' => '30rs-donation',
        ]);

        DB::table('donation_types')->insert([
            'name' => 'Zakat',
            'slug' => 'zakat',
        ]);
    }
}
