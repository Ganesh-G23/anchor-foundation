<?php

namespace Database\Seeders;

use App\Models\CauseApplicationStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CauseApplicationStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $arr = [
            [
                'name' => 'Pending for Review',
                'code' => 'pending_for_review',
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
                'name' => 'On Hold',
                'code' => 'on_hold',
                'color' => '#FF9800',
                'color_class' => 'warning',
                'status' => 1,
            ],
            [
                'name' => 'Campaign Report Pending',
                'code' => 'campaign_report_pending',
                'color' => '#007bff',
                'color_class' => 'primary',
                'status' => 1,
            ],
            [
                'name' => 'Campaign Report Approved',
                'code' => 'campaign_report_approved',
                'color' => '#4CAF50',
                'color_class' => 'success',
                'status' => 1,
            ],
            [
                'name' => 'Campaign Report Rejected',
                'code' => 'campaign_report_rejected',
                'color' => '#F44336',
                'color_class' => 'danger',
                'status' => 1,
            ],
            [
                'name' => 'Campaign Completed',
                'code' => 'campaign_completed',
                'color' => '#4CAF50',
                'color_class' => 'success',
                'status' => 1,
            ],
        ];

        CauseApplicationStatus::truncate();

        foreach ($arr as $item) {
            CauseApplicationStatus::create($item);
        }
    }
}
