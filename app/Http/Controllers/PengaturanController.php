<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use App\Support\Aktivitas;

class PengaturanController extends Controller
{
    public function edit()
    {
        return view('pengaturan.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name'             => ['required', 'string', 'max:100'],
            'email'            => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'current_password' => ['required_with:password', 'nullable', 'current_password'],
            'password' => ['nullable', 'confirmed', 'different:current_password', Password::defaults()],
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();
        Aktivitas::catat('akun_ubah', 'Mengubah data akun sendiri' . (! empty($data['password']) ? ', password diganti' : ''));

        return back()->with('success', 'Pengaturan akun disimpan.');
    }
}
