<?php

namespace App\Http\Controllers;

use App\Exceptions\CarWashBusinessException;
use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\Staff;
use App\Models\VehicleType;
use App\Models\WashTransaction;
use App\Services\CarWashManagerService;
use Illuminate\Http\Request;

class WashTransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = WashTransaction::with(['vehicleType', 'servicePackage', 'staff', 'membership'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('plate_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('queue_code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $query->whereHas('servicePackage', function ($q) use ($request) {
                $q->where('category', $request->category);
            });
        }

        $transactions = $query->paginate(10)->withQueryString();
        $vehicleTypes = VehicleType::all();
        $packages = ServicePackage::all();
        $staffs = Staff::where('status', 'available')->get();
        $memberships = Membership::all();

        return view('transactions.index', compact('transactions', 'vehicleTypes', 'packages', 'staffs', 'memberships'));
    }

    public function store(Request $request, CarWashManagerService $manager)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'plate_number' => 'required|string|max:20',
            'vehicle_type_id' => 'required|exists:vehicle_types,id',
            'service_package_id' => 'required|exists:service_packages,id',
            'staff_id' => 'required|exists:staffs,id',
            'bay_number' => 'required|integer|min:1|max:4',
            'coating_layers' => 'nullable|integer|min:1|max:5',
            'include_vacuum' => 'nullable|boolean',
            'member_code' => 'nullable|string',
        ]);

        try {
            $trx = $manager->createTransaction($validated, auth()->id());
            return redirect()->route('transactions.index')
                ->with('success', "Antrean {$trx->queue_code} berhasil dibuat di Bay #{$trx->bay_number}!");
        } catch (CarWashBusinessException $e) {
            return back()->withInput()->with('error', "[{$e->getErrorCode()}] {$e->getMessage()}");
        }
    }

    public function updateStatus(Request $request, WashTransaction $transaction, CarWashManagerService $manager)
    {
        $request->validate([
            'status' => 'required|in:waiting,washing,finishing,completed',
        ]);

        $manager->updateTransactionStatus($transaction, $request->status);
        return back()->with('success', "Status {$transaction->queue_code} diperbarui menjadi {$request->status}.");
    }

    public function destroy(WashTransaction $transaction)
    {
        if ($transaction->status !== 'completed') {
            $transaction->staff->update(['status' => 'available']);
        }
        $transaction->delete();
        return back()->with('success', 'Data transaksi berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

        $transactions = WashTransaction::with(['servicePackage', 'vehicleType', 'staff'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->get();

        $totalRevenue = $transactions->sum('total_price');
        $totalDiscount = $transactions->sum('discount_amount');
        $totalTax = $transactions->sum('tax_amount');

        return view('reports.index', compact('transactions', 'totalRevenue', 'totalDiscount', 'totalTax', 'startDate', 'endDate'));
    }
}