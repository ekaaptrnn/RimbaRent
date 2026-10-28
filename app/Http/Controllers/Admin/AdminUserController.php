<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('cari');
        $role = $request->query('role');

        $query = User::withCount('bookings')->latest();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if (!empty($role)) {
            $query->where('role', $role);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|min:10',
            'password' => 'required|min:6',
            'role' => 'required|in:USER,STAFF,ADMIN',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password'], ['rounds' => 10]),
            'role' => $data['role'],
        ]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'USER_CREATED',
            'entity' => 'User',
            'entity_id' => (string) $user->id,
            'detail' => "Membuat akun {$user->role}: {$user->name} ({$user->email}).",
        ]);

        return back()->with('success', "Pengguna {$user->name} ({$user->role}) berhasil dibuat.");
    }

    public function updateRole(Request $request, int $id)
    {
        $user = User::findOrFail($id);
        $newRole = $request->input('role');

        if (!in_array($newRole, ['USER', 'STAFF', 'ADMIN'])) {
            return back()->with('error', 'Role tidak valid.');
        }

        // Safeguard: Cannot demote sole ADMIN
        if ($user->role === 'ADMIN' && $newRole !== 'ADMIN') {
            $adminCount = User::where('role', 'ADMIN')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat menurunkan role Admin ini karena ia merupakan satu-satunya Admin di sistem.');
            }
        }

        $oldRole = $user->role;
        $user->update(['role' => $newRole]);

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'USER_ROLE_CHANGED',
            'entity' => 'User',
            'entity_id' => (string) $user->id,
            'detail' => "Mengubah role {$user->name} dari {$oldRole} menjadi {$newRole}.",
        ]);

        return back()->with('success', "Role {$user->name} berhasil diubah menjadi {$newRole}.");
    }

    public function destroy(int $id)
    {
        $user = User::withCount('bookings')->findOrFail($id);

        if ($user->bookings_count > 0) {
            return back()->with('error', 'Pengguna yang memiliki riwayat booking tidak dapat dihapus.');
        }

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->role === 'ADMIN') {
            $adminCount = User::where('role', 'ADMIN')->count();
            if ($adminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya Admin di sistem.');
            }
        }

        $name = $user->name;
        $user->delete();

        ActivityLog::create([
            'id' => (string) Str::uuid(),
            'actor_id' => Auth::id(),
            'action' => 'USER_DELETED',
            'entity' => 'User',
            'entity_id' => (string) $id,
            'detail' => "Menghapus akun pengguna: {$name}.",
        ]);

        return back()->with('success', "Pengguna {$name} berhasil dihapus.");
    }
}
