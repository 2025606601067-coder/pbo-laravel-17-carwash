<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function index(Request $request): View
    {
        $memberships = Membership::query()
            ->when($request->filled('search'), function ($q) use ($request): void {
                $s = trim((string) $request->input('search'));
                $q->where(function ($sub) use ($s): void {
                    $sub->where('customer_name', 'like', "%{$s}%")
                        ->orWhere('plate_number', 'like', "%{$s}%")
                        ->orWhere('member_code', 'like', "%{$s}%");
                });
            })
            ->when($request->filled('tier'), fn($q) => $q->where('tier', $request->input('tier')))
            ->latest()
            ->get();

        return view('memberships.index', compact('memberships'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'plate_number' => strtoupper(trim((string) $request->input('plate_number'))),
        ]);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'plate_number' => ['required', 'string', 'max:20', 'unique:memberships,plate_number'],
            'tier' => ['required', 'in:silver,gold,platinum'],
            'expires_at' => ['required', 'date', 'after:today'],
        ]);

        $data['member_code'] = 'MBR-' . strtoupper(Str::random(6));

        Membership::create($data);

        return back()->with('success', 'Member baru berhasil didaftarkan.');
    }

    public function update(Request $request, Membership $membership): RedirectResponse
    {
        $request->merge([
            'plate_number' => strtoupper(trim((string) $request->input('plate_number'))),
        ]);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'plate_number' => [
                'required',
                'string',
                'max:20',
                Rule::unique('memberships', 'plate_number')->ignore($membership->id),
            ],
            'tier' => ['required', 'in:silver,gold,platinum'],
            'expires_at' => ['required', 'date'],
        ]);

        $membership->update($data);

        return back()->with('success', 'Data membership berhasil diperbarui.');
    }

    public function destroy(Membership $membership): RedirectResponse
    {
        $membership->delete();
        return back()->with('success', 'Data membership berhasil dihapus.');
    }
}
