<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\ServicePackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServicePackageController extends Controller
{
    public function index(Request $request): View
    {
        $packages = ServicePackage::query()
            ->when($request->filled('category'), fn($q) => $q->where('category', $request->input('category')))
            ->when($request->filled('search'), fn($q) => $q->where('name', 'like', '%' . trim((string) $request->input('search')) . '%'))
            ->orderBy('category')
            ->orderBy('base_price')
            ->get();

        return view('packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'code' => is_string($request->input('code')) ? strtoupper(trim($request->input('code'))) : $request->input('code'),
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
        ]);

        $isCoating = $request->input('category') === 'ceramic_coating';

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9-]+$/', 'unique:service_packages,code'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:express_wash,ceramic_coating'],
            'base_price' => ['required', 'numeric', 'min:15000', 'max:100000000'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:600'],
            'coating_layers' => $isCoating
                ? ['required', 'integer', 'min:1', 'max:5']
                : ['nullable', 'integer', 'min:0', 'max:5'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.regex' => 'Kode paket hanya boleh berisi huruf besar, angka, atau tanda hubung.',
        ]);

        $data['coating_layers'] = $isCoating ? (int) $data['coating_layers'] : 0;
        $data['is_active'] = true;

        ServicePackage::create($data);

        return back()->with('success', 'Paket layanan cuci/coating berhasil ditambahkan.');
    }

    public function update(Request $request, ServicePackage $package): RedirectResponse
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
        ]);

        $isCoating = $request->input('category') === 'ceramic_coating';

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:express_wash,ceramic_coating'],
            'base_price' => ['required', 'numeric', 'min:15000', 'max:100000000'],
            'duration_minutes' => ['required', 'integer', 'min:10', 'max:600'],
            'coating_layers' => $isCoating
                ? ['required', 'integer', 'min:1', 'max:5']
                : ['nullable', 'integer', 'min:0', 'max:5'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['coating_layers'] = $isCoating ? (int) $data['coating_layers'] : 0;
        $data['is_active'] = $request->boolean('is_active');

        $package->update($data);

        return back()->with('success', 'Paket layanan berhasil diperbarui.');
    }

    public function destroy(ServicePackage $package): RedirectResponse
    {
        if ($package->washOrders()->exists()) {
            return back()->with('error', 'Paket layanan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $package->delete();

        return back()->with('success', 'Paket layanan berhasil dihapus.');
    }
}
