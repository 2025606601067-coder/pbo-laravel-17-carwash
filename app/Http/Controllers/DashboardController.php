<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\WashBay;
use App\Models\WashOrder;
use App\Services\QueueManagementService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly QueueManagementService $queueService
    ) {}

    public function index(): View
    {
        $todayRevenue = (float) WashOrder::where('status', 'completed')
            ->whereNotNull('completed_at')
            ->whereDate('completed_at', today())
            ->sum('total_price');

        $activeQueueCount = WashOrder::whereIn('status', ['waiting', 'in_progress'])->count();
        $availableBaysCount = WashBay::where('status', 'available')->count();
        $totalBaysCount = WashBay::count();
        $activeMembersCount = Membership::whereDate('expires_at', '>=', today())->count();

        $bays = WashBay::with(['activeOrder.vehicleType', 'activeOrder.servicePackage'])->get();
        $liveQueueBoard = $this->queueService->getLiveQueueBoard();

        return view('dashboard.index', compact(
            'todayRevenue',
            'activeQueueCount',
            'availableBaysCount',
            'totalBaysCount',
            'activeMembersCount',
            'bays',
            'liveQueueBoard'
        ));
    }
}
