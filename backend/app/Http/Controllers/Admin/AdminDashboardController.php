<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function overview()
    {
        return [
            'totals' => [
                'employees' => User::count(),
                'campaigns' => Campaign::count(),
                'donations_succeeded' => Donation::where('status','succeeded')->count(),
                'amount_raised' => (float) Donation::where('status','succeeded')->sum('amount'),
            ],
            'latest_donations' => Donation::with(['user:id,name','campaign:id,title'])->latest()->limit(10)->get(),
        ];
    }
}
