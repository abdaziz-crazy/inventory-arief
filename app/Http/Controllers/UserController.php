<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Support\Aktivitas;

class UserController extends Controller
{
    public function index()
    {
        return view('users.index', ['users' => User::orderBy('role')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('users.form', ['user' => new User(['role' => 'user', 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ]);

        Aktivitas::catat('pengguna_tambah', "Menambah pengguna {$user->email} (role {$user->role})");

        return redirect()->route('users.index')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role'     => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $roleLama = $user->role;
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        // Super Admin tidak bisa menurunkan / menonaktifkan akunnya sendiri
        if ($user->id !== Auth::id()) {
            $user->role      = $data['role'];
            $user->is_active = $request->boolean('is_active');
        }
        $user->save();

        $ket = "Mengubah pengguna {$user->email}";
        if ($roleLama !== $user->role) {
            $ket .= " (role {$roleLama} → {$user->role})";
        }
        if (! empty($data['password'])) {
            $ket .= ', password diganti';
        }
        Aktivitas::catat('pengguna_ubah', $ket);

        return redirect()->route('users.index')->with('success', 'Data pengguna diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        Aktivitas::catat('pengguna_hapus', "Menghapus pengguna {$user->email}");
        $user->delete();

        return back()->with('success', 'Pengguna dihapus.');
    }
    public function terhapus()
    {
        return view('users.terhapus', [
            'users' => User::onlyTrashed()->latest('deleted_at')->get(),
        ]);
    }

    public function pulihkan($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();
        Aktivitas::catat('pengguna_pulihkan', "Memulihkan pengguna {$user->email}");

        return redirect()->route('users.index')->with('success', 'Pengguna dipulihkan.');
    }
}
