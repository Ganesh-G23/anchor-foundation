<?php

namespace Database\Seeders;

use App\Models\SmsTemplate;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SmsTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $templates = [
            [
                'name' => 'mobile_otp',
                'template_id' => null,
                'template' => '{otp} is your OTP to verify your mobile number on Connect Ummah. This OTP is valid for 10 minutes. Do not share it with anyone.',
                'variables' => ['otp'],
                'description' => 'Mobile OTP verification for user',
                'status' => 1,
                'provider' => 'takesolution',
            ],
        ];

        // Check if templates already exist to avoid duplicates
        foreach ($templates as $template) {
            SmsTemplate::updateOrCreate(
                ['name' => $template['name']],
                $template
            );
        }
    }
}
