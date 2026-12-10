<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use App\Models\ServicePackage;
use App\Models\Staff;
use App\Models\VehicleType;
use Illuminate\Http\Request;

class MasterDataController extends Controller
{
    public function index()
    {
        return view('master.index', [
            'vehicleTypes' => VehicleType::all(),
            'packages' => ServicePackage::all(),
            'staffs' => Staff::all(),
            'memberships' => Membership::all(),
        ]);
    }

    public function storeVehicle(Request $request)
    {
        VehicleType::create($request->validate([
            'name' => 'required|string|max:100',
            'price_multiplier' => 'required|numeric|min:0.5|max:5',
            'description' => 'nullable|string',
        ]));
        return back()->with('success', 'Jenis kendaraan ditambahkan.');
    }

    public function deleteVehicle(VehicleType $vehicleType)
    {
        $vehicleType->delete();
        return back()->with('success', 'Jenis kendaraan dihapus.');
    }

    public function storePackage(Request $request)
    {
        ServicePackage::create($request->validate([
            'name' => 'required|string|max:100',
            'category' => 'required|in:express_wash,ceramic_coating',
            'base_price' => 'required|numeric|min:0',
            'base_duration_minutes' => 'required|integer|min:10',
            'description' => 'nullable|string',
        ]));
        return back()->with('success', 'Paket layanan ditambahkan.');
    }

    public function deletePackage(ServicePackage $servicePackage)
    {
        $servicePackage->delete();
        return back()->with('success', 'Paket layanan dihapus.');
    }

    public function storeStaff(Request $request)
    {
        Staff::create($request->validate([
            'name' => 'required|string|max:100',
            'specialty' => 'required|string|max:100',
            'status' => 'required|in:available,busy,off',
        ]));
        return back()->with('success', 'Petugas ditambahkan.');
    }

    public function deleteStaff(Staff $staff)
    {
        $staff->delete();
        return back()->with('success', 'Petugas dihapus.');
    }

    public function storeMember(Request $request)
    {
        $data = $request->validate([
            'member_code' => 'required|string|unique:memberships,member_code',
            'customer_name' => 'required|string|max:100',
            'plate_number' => 'required|string|max:20',
            'phone' => 'required|string|max:20',
            'tier' => 'required|in:silver,gold,platinum',
        ]);
        $data['member_code'] = strtoupper($data['member_code']);
        $data['plate_number'] = strtoupper($data['plate_number']);
        Membership::create($data);
        return back()->with('success', 'Membership baru terdaftar.');
    }

    public function deleteMember(Membership $membership)
    {
        $membership->delete();
        return back()->with('success', 'Membership dihapus.');
    }
}