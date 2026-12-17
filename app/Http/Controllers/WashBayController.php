<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\WashBay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WashBayController extends Controller
{
    public function index(): View
    {
        $bays = WashBay::with('activeOrder')->orderBy('bay_code')->get();
        return view('bays.index', compact('bays'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'bay_code' => is_string($request->input('bay_code'))
                ? strtoupper(trim($request->input('bay_code')))
                : $request->input('bay_code'),
            'name' => is_string($request->input('name'))
                ? trim($request->input('name'))
                : $request->input('name'),
        ]);

        $data = $request->validate([
            'bay_code' => ['required', 'string', 'max:15', 'regex:/^[A-Z0-9-]+$/', 'unique:wash_bays,bay_code'],
            'name' => ['required', 'string', 'max:100'],
            'bay_type' => ['required', 'in:wash,detailing'],
        ], [
            'bay_code.regex' => 'Kode bilik hanya boleh berisi huruf besar, angka, atau tanda hubung.',
        ]);

        WashBay::create($data + ['status' => 'available']);

        return back()->with('success', 'Slot Antrean Bay baru berhasil ditambahkan.');
    }

    public function update(Request $request, WashBay $bay): RedirectResponse
    {
        $isDetailingName = str_contains(strtolower($bay->name), 'poles')
            || str_contains(strtolower($bay->name), 'coating')
            || str_contains(strtolower($bay->name), 'inframerah');

        $fallbackType = in_array($bay->bay_type, ['wash', 'detailing'], true)
            ? $bay->bay_type
            : ($isDetailingName ? 'detailing' : 'wash');

        $request->merge([
            'name' => is_string($request->input('name'))
                ? trim($request->input('name'))
                : $bay->name,
            'bay_type' => in_array($request->input('bay_type'), ['wash', 'detailing'], true)
                ? $request->input('bay_type')
                : $fallbackType,
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'bay_type' => ['required', 'in:wash,detailing'],
            'status' => ['required', 'in:available,occupied,maintenance'],
        ]);

        $error = DB::transaction(function () use ($bay, $data): ?string {
            $lockedBay = WashBay::lockForUpdate()->findOrFail($bay->id);
            $activeOrder = $lockedBay->washOrders()
                ->with('servicePackage')
                ->whereIn('status', ['waiting', 'in_progress'])
                ->first();

            if ($activeOrder !== null && $data['status'] !== 'occupied') {
                return "Status {$lockedBay->bay_code} tidak dapat diubah karena masih ada tiket aktif ({$activeOrder->queue_number}). Selesaikan atau batalkan tiket terlebih dahulu.";
            }

            if ($activeOrder === null && $data['status'] === 'occupied') {
                return "Status {$lockedBay->bay_code} tidak dapat diubah menjadi 'Terisi' secara manual tanpa tiket antrean aktif.";
            }

            if (
                $activeOrder !== null
                && $activeOrder->servicePackage?->category === 'ceramic_coating'
                && $data['bay_type'] !== 'detailing'
            ) {
                return "Jenis ruangan {$lockedBay->bay_code} tidak dapat diubah ke bilik cuci saat sedang mengerjakan paket Ceramic Coating ({$activeOrder->queue_number}).";
            }

            $lockedBay->update($data);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return back()->with('success', "Status {$bay->bay_code} berhasil diperbarui.");
    }

    public function destroy(WashBay $bay): RedirectResponse
    {
        if ($bay->washOrders()->exists()) {
            return back()->with('error', 'Bay memiliki riwayat transaksi sehingga tidak bisa dihapus.');
        }

        $bay->delete();

        return back()->with('success', 'Bay berhasil dihapus.');
    }
}
