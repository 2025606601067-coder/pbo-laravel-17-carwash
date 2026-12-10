<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\Staff;
use App\Models\WashTransaction;
use App\Services\CarWashManagerService;

class DashboardController extends Controller
{
    public function index(CarWashManagerService $manager)
    {
        $bays = $manager->getBayStatus();
        $todayRevenue = WashTransaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_price');
        $activeCount = WashTransaction::whereIn('status', ['waiting', 'washing', 'finishing'])->count();
        $availableStaff = Staff::where('status', 'available')->count();
        $totalMembers = Membership::count();

        return view('dashboard', compact('bays', 'todayRevenue', 'activeCount', 'availableStaff', 'totalMembers'));
    }
}