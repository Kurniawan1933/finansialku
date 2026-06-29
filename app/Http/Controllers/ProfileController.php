<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // ===========================
    // Update Nama & Email
    // ===========================
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore(Auth::id()),
            ],
        ]);

        $user = Auth::user();

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    // ===========================
    // Ganti Password
    // ===========================
    public function changePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password_baru' => 'required|min:3|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password_lama, $user->password)) {

            return back()->withErrors([
                'password_lama' => 'Password lama salah.'
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password_baru)
        ]);

        return back()->with(
            'success',
            'Password berhasil diubah.'
        );
    }

    // ===========================
    // Upload Foto
    // ===========================
    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();

        if ($request->hasFile('photo')) {

            $namaFile = time() . '_' . $request->photo->getClientOriginalName();

            $request->photo->storeAs(
                'profile',
                $namaFile,
                'public'
            );

            $user->update([
                'photo' => $namaFile
            ]);
        }

        return back()->with(
            'success',
            'Foto profil berhasil diperbarui.'
        );
    }
}
