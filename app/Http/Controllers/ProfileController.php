<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil user & form update photo profile.
     */
    public function edit()
    {
        $user = Auth::user();

        return view('profile.edit', compact('user'));
    }

    /**
     * Memproses update photo profile (Single File Upload) & data dasar profil.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'            => 'required|string|max:100',
            'profile_picture' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required'            => 'Nama lengkap wajib diisi.',
            'profile_picture.required' => 'Silakan pilih file foto profil terlebih dahulu.',
            'profile_picture.image'    => 'File yang diunggah harus berupa gambar.',
            'profile_picture.mimes'    => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'profile_picture.max'      => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        // Hapus foto profil lama dari storage agar tidak menumpuk
        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Simpan file baru ke storage/app/public/profile-pictures
        $path = $request->file('profile_picture')->store('profile-pictures', 'public');

        // Simpan path relatif ke database (tabel users)
        $user->update([
            'name'            => trim($request->name),
            'profile_picture' => $path,
        ]);

        return back()->with('success', 'Photo profile berhasil diperbarui!');
    }

    /**
     * Menghapus photo profile saat ini dan kembali ke avatar default.
     */
    public function destroyPhoto()
    {
        $user = Auth::user();

        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        $user->update([
            'profile_picture' => null,
        ]);

        return back()->with('success', 'Photo profile berhasil dihapus.');
    }
}
