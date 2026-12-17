<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Exceptions\BayUnavailableException;
use App\Exceptions\InvalidWashServiceException;
use App\Http\Requests\StoreWashOrderRequest;
use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\User;
use App\Models\VehicleType;
use App\Models\WashBay;
use App\Models\WashOrder;
use App\Services\QueueManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WashOrderController extends Controller
{
    public function __construct(
        private readonly QueueManagementService $queueService
    ) {}

    public function index(Request $request): View
    {
        $query = WashOrder::with(['vehicleType', 'servicePackage', 'washBay', 'membership', 'staff'])
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search): void {
                $q->where('queue_number', 'like', "%{$search}%")
                    ->orWhere('plate_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('category')) {
            $category = $request->input('category');
            $query->whereHas('servicePackage', fn($q) => $q->where('category', $category));
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('orders.index', compact('orders'));
    }

    public function create(): View
    {
        $vehicles = VehicleType::orderBy('price_multiplier')->get();
        $packages = ServicePackage::where('is_active', true)->orderBy('category')->get();
        $bays = WashBay::orderBy('bay_code')->get();
        $memberships = Membership::whereDate('expires_at', '>=', today())->orderBy('customer_name')->get();
        $staffs = User::orderBy('name')->get();

        return view('orders.create', compact('vehicles', 'packages', 'bays', 'memberships', 'staffs'));
    }

    public function estimate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vehicle_type_id' => ['required', 'exists:vehicle_types,id'],
            'service_package_id' => [
                'required',
                Rule::exists('service_packages', 'id')->where('is_active', true),
            ],
            'membership_id' => ['nullable', 'exists:memberships,id'],
        ]);

        try {
            $result = $this->queueService->previewCalculation(
                (int) $validated['vehicle_type_id'],
                (int) $validated['service_package_id'],
                isset($validated['membership_id']) ? (int) $validated['membership_id'] : null
            );

            return response()->json(['ok' => true, 'data' => $result]);
        } catch (InvalidWashServiceException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        }
    }

    public function store(StoreWashOrderRequest $request): RedirectResponse
    {
        try {
            $order = $this->queueService->enqueueVehicle($request->validated());

            return redirect()
                ->route('orders.index')
                ->with('success', "Tiket antrean {$order->queue_number} berhasil dibuat dan dialokasikan ke {$order->washBay->bay_code}.");
        } catch (BayUnavailableException | InvalidWashServiceException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function updateStatus(Request $request, WashOrder $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:waiting,in_progress,completed,cancelled'],
        ]);

        try {
            $updated = $this->queueService->transitionStatus($order, $validated['status']);

            return back()->with('success', "Status tiket {$updated->queue_number} diperbarui.");
        } catch (BayUnavailableException | InvalidWashServiceException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
