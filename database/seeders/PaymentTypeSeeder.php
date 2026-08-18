<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PaymentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('cause_utilization_payment_types')->insert([
            'name' => 'Cheque/Draft',
        ]);

        DB::table('cause_utilization_payment_types')->insert([
            'name' => 'Cash',
        ]);

        DB::table('cause_utilization_payment_types')->insert([
            'name' => 'Online',
        ]);
    }
}
