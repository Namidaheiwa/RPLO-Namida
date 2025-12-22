<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index() { $users = User::paginate(10); return view('admin.users.index', compact('users')); }
    public function create() { return view('admin.users.create'); }
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => ['required', 'in:admin,pengelola,anggota'],
            'telepon' => ['nullable', 'string', 'max:15'], 'alamat' => ['nullable', 'string'],
        ]);
        User::create(['name' => $request->name, 'email' => $request->email, 'password' => Hash::make($request->password), 'role' => $request->role, 'alamat' => $request->alamat, 'telepon' => $request->telepon]);
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }
    public function show(User $user) { return redirect()->route('admin.users.edit', $user); }
    public function edit(User $user) { return view('admin.users.edit', compact('user')); }
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'in:admin,pengelola,anggota'],
            'telepon' => ['nullable', 'string', 'max:15'], 'alamat' => ['nullable', 'string'],
        ]);
        $userData = ['name' => $request->name, 'email' => $request->email, 'role' => $request->role, 'telepon' => $request->telepon, 'alamat' => $request->alamat];
        if ($request->filled('password')) {
            $request->validate(['password' => ['required', 'confirmed', Rules\Password::defaults()]]);
            $userData['password'] = Hash::make($request->password);
        }
        $user->update($userData);
        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }
    public function destroy(User $user)
    {
        if (auth()->id() == $user->id) { return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.'); }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }
    public function verify(User $user)
    {
        // Cek apakah pengguna belum terverifikasi
        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified(); // Ini akan mengisi email_verified_at
            return redirect()->route('admin.users.index')->with('success', 'Email pengguna ' . $user->name . ' berhasil diverifikasi.');
        }

        return redirect()->route('admin.users.index')->with('info', 'Email pengguna ' . $user->name . ' sudah terverifikasi sebelumnya.');
    }
}