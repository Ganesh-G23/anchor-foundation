<?php

namespace App\Http\Controllers\Cron;
use Carbon\Carbon;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CauseApplication;

class CauseCronController extends Controller
{
    public function checkDeadline()
    {
        $causeApplications = CauseApplication::where('deadline', '<', Carbon::now())->update([
            'is_closed' => 1,
        ]);

        // todo: expire razorpay qr code
    }
}
