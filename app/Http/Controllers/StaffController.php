<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(): View
    {
        $staffs = User::withCount('washOrders')->orderBy('role')->orderBy('name')->get();
        return view('staff.index', compact('staffs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'email' => is_string($request->input('email')) ? strtolower(trim($request->input('email'))) : $request->input('email'),
            'shift' => is_string($request->input('shift')) ? trim($request->input('shift')) : $request->input('shift'),
            'phone' => is_string($request->input('phone')) ? (trim($request->input('phone')) ?: null) : $request->input('phone'),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:admin,petugas'],
            'shift' => ['required', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'phone.regex' => 'Nomor telepon harus berisi 8–20 karakter angka, spasi, +, atau tanda hubung.',
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return back()->with('success', 'Akun petugas/admin berhasil ditambahkan.');
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $request->merge([
            'name' => is_string($request->input('name')) ? trim($request->input('name')) : $request->input('name'),
            'shift' => is_string($request->input('shift')) ? trim($request->input('shift')) : $request->input('shift'),
            'phone' => is_string($request->input('phone')) ? (trim($request->input('phone')) ?: null) : $request->input('phone'),
        ]);

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'role' => ['required', 'in:admin,petugas'],
            'shift' => ['required', 'string', 'max:60'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'phone.regex' => 'Nomor telepon harus berisi 8–20 karakter angka, spasi, +, atau tanda hubung.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        if ($staff->id === Auth::id() && $staff->role === UserRole::ADMIN && $data['role'] !== UserRole::ADMIN->value) {
            return back()->with('error', 'Anda tidak dapat menurunkan peran akun administrator Anda sendiri.');
        }

        if ($staff->role === UserRole::ADMIN && $data['role'] !== UserRole::ADMIN->value) {
            $adminCount = User::where('role', UserRole::ADMIN->value)->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Minimal harus ada satu akun administrator aktif di sistem.');
            }
        }

        if (isset($data['password']) && $data['password'] !== '') {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $staff->update($data);

        return back()->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroy(User $staff): RedirectResponse
    {
        if ($staff->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang login.');
        }

        if ($staff->washOrders()->exists()) {
            return back()->with('error', 'Petugas memiliki riwayat pengerjaan sehingga tidak bisa dihapus.');
        }

        $staff->delete();

        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }
}
