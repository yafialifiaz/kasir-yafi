<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // tampilkan form reset password custom
    public function showResetPasswordForm($id)
    {
        $user = User::findOrFail($id);
        return view('auth.resetpassword', compact('user'));
    }

    // reset password dengan validasi default password dan new password
    public function resetPasswordCustom(Request $request, $id)
    {
        // validasi input
        $request->validate([
            'default_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        // ambil password default dari .env atau pakai 'admin123'
        $defaultPassword = env('DEFAULT_RESET_PASSWORD', 'admin123');

        // cek default password yang dimasukkan user
        if ($request->default_password !== $defaultPassword) {
            return back()->withErrors(['default_password' => 'Password default salah.'])->withInput();
        }

        // cari user berdasarkan id
        $user = User::findOrFail($id);

        // update password user
        $user->password = Hash::make($request->new_password);
        $user->save();

        // redirect dengan pesan sukses
        return redirect()->route('register.index')->with('success', 'Password berhasil diubah.');
    }
}
