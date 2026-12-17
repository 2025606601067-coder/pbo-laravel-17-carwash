<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\VehicleType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleTypeController extends Controller
{
    public function index(Request $request): View
    {
        $vehicles = VehicleType::query()
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . trim((string) $request->input('search')) . '%'))
            ->orderBy('price_multiplier')
            ->get();

        return view('vehicles.index', compact('vehicles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => is_string($request->input('code')) ? strtoupper(trim($request->input('code'))) : $request->input('code'),
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
        ]);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', 'unique:vehicle_types,code'],
            'name' => ['required', 'string', 'max:100'],
            'price_multiplier' => ['required', 'numeric', 'min:1', 'max:5'],
            'extra_minutes' => ['required', 'integer', 'min:0', 'max:240'],
            'description' => ['nullable', 'string', 'max:255'],
        ], [
            'code.regex' => 'Kode kategori hanya boleh berisi huruf besar, angka, atau tanda hubung.',
        ]);

        VehicleType::create($data);

        return back()->with('success', 'Jenis kendaraan berhasil ditambahkan.');
    }

    public function update(Request $request, VehicleType $vehicle): RedirectResponse
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'price_multiplier' => ['required', 'numeric', 'min:1', 'max:5'],
            'extra_minutes' => ['required', 'integer', 'min:0', 'max:240'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $vehicle->update($data);

        return back()->with('success', 'Data jenis kendaraan berhasil diperbarui.');
    }

    public function destroy(VehicleType $vehicle): RedirectResponse
    {
        if ($vehicle->washOrders()->exists()) {
            return back()->with('error', 'Jenis kendaraan tidak dapat dihapus karena sudah dipakai pada riwayat transaksi.');
        }

        $vehicle->delete();

        return back()->with('success', 'Jenis kendaraan berhasil dihapus.');
    }
}
