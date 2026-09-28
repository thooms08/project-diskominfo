<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StaffAccountController extends Controller
{
    /**
     * Tampilkan halaman utama manajemen akun staff.
     */
    public function index()
    {
        return view('dashboard.staff.index');
    }

    /**
     * Ambil data tabel staff via AJAX (mendukung pencarian dan filter tab).
     */
    public function search(Request $request)
    {
        $query = User::where('role', 'staff');

        // Filter tab aktif / non-aktif
        $tab = $request->get('tab', 'active');
        if ($tab === 'non-active') {
            $query->where('status', 'non-active');
        } else {
            $query->where('status', 'active');
        }

        // Pencarian nama, username, atau email
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('username', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        $staffList = $query->latest()->get();

        return view('dashboard.staff.partials.staff-table', compact('staffList', 'tab'));
    }

    /**
     * Simpan akun staff baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'username'              => 'required|string|max:255|unique:users,username',
            'email'                 => 'required|email|max:255|unique:users,email',
            'password'              => 'required|string|min:8|confirmed',
        ], [
            'name.required'         => 'Nama wajib diisi.',
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'staff',
            'status'   => 'active',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Akun staff berhasil ditambahkan.',
        ]);
    }

    /**
     * Ambil data satu staff untuk ditampilkan di modal edit.
     */
    public function show(User $user)
    {
        if ($user->role !== 'staff') {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => [
                'id'       => $user->id,
                'name'     => $user->name,
                'username' => $user->username,
                'email'    => $user->email,
                'status'   => $user->status,
            ],
        ]);
    }

    /**
     * Perbarui data akun staff.
     * Admin hanya mengisi field yang ingin diubah (password opsional).
     */
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'staff') {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'username' => ['required', 'string', 'max:255', Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'status'   => 'required|in:active,non-active',
            'password' => 'nullable|string|min:8|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah digunakan.',
            'status.required'    => 'Status wajib dipilih.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $data = [
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
            'status'   => $request->status,
        ];

        // Hanya update password jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Data akun staff berhasil diperbarui.',
        ]);
    }

    /**
     * Cek ketersediaan username (untuk polling AJAX di modal tambah/edit).
     */
    public function checkUsername(Request $request)
    {
        $username  = $request->get('username', '');
        $excludeId = $request->get('exclude_id'); // diisi saat edit agar tidak bentrok dengan diri sendiri

        $query = User::where('username', $username);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $exists = $query->exists();

        return response()->json([
            'available' => !$exists,
            'message'   => $exists ? 'Username sudah digunakan.' : 'Username tersedia.',
        ]);
    }

    /**
     * Cek ketersediaan email (untuk polling AJAX di modal tambah/edit).
     */
    public function checkEmail(Request $request)
    {
        $email     = $request->get('email', '');
        $excludeId = $request->get('exclude_id');

        $query = User::where('email', $email);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $exists = $query->exists();

        return response()->json([
            'available' => !$exists,
            'message'   => $exists ? 'Email sudah digunakan.' : 'Email tersedia.',
        ]);
    }

    /**
     * Hapus akun staff (soft delete).
     */
    public function destroy(User $user)
    {
        if ($user->role !== 'staff') {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan.'], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'Akun staff berhasil dihapus.',
        ]);
    }
}
