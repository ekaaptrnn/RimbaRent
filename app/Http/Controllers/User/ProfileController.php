<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $recentBookings = $user->bookings()
            ->with(['items.equipment', 'package', 'cancelRequests'])
            ->latest()
            ->take(3)
            ->get();

        // Ringkasan singkat untuk kartu statistik di halaman profil
        $stats = [
            'total' => $user->bookings()->count(),
            'menunggu' => $user->bookings()->where('status', 'PENDING_PAYMENT')->count(),
            'aktif' => $user->bookings()->whereIn('status', ['CONFIRMED', 'PICKED_UP', 'RETURNED'])->count(),
            'selesai' => $user->bookings()->where('status', 'COMPLETED')->count(),
        ];

        return view('user.profile', compact('user', 'recentBookings', 'stats'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'phone' => 'required|string|min:10|regex:/^[0-9+]+$/',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profil pribadi berhasil diperbarui.');
    }

    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini salah.']);
        }

        $user->update([
            'password' => Hash::make($request->password, ['rounds' => 10]),
        ]);

        return back()->with('success', 'Password Anda berhasil diubah.');
    }
}
