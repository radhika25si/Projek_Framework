<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Notifications\WelcomeUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%")
                    ->orWhere('role', 'like', "%{$keyword}%");
            });
        }

        $data['dataUser'] = $query->get();
        return view('admin.user.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         // 1. Validasi input form
        $request->validate([
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:users,email',
            'role'            => 'required|in:Admin,Pelanggan',
            'password'        => 'required|min:8|confirmed',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'name.required'          => 'Nama lengkap wajib diisi!',
            'email.required'         => 'Email wajib diisi!',
            'email.unique'           => 'Email sudah terdaftar, gunakan email lain!',
            'role.required'          => 'Role wajib dipilih!',
            'role.in'                => 'Role harus Admin atau Pelanggan!',
            'password.required'      => 'Password wajib diisi!',
            'password.min'           => 'Password minimal 8 karakter!',
            'password.confirmed'     => 'Konfirmasi password tidak cocok!',
            'profile_picture.image'  => 'Photo profile harus berupa file gambar!',
            'profile_picture.mimes'  => 'Format foto harus JPEG, PNG, JPG, atau WEBP!',
            'profile_picture.max'    => 'Ukuran foto maksimal 2 MB!',
        ]);
        // 2. Siapkan data dan enkripsi password
        $data['name']     = $request->name;
        $data['email']    = $request->email;
        $data['role']     = $request->role;
        $data['password'] = Hash::make($request->password);

        // Simpan single file photo profile ke disk public jika diunggah
        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }

        // 3. Simpan ke database
        $user = User::create($data);

        // 4. Kirim notifikasi email selamat datang ke user baru
        $user->notify(new WelcomeUser());

        // 5. Redirect kembali ke index dengan pesan sukses
        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan dan email notifikasi terkirim!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $data['dataUser'] = User::findOrFail($id);
        return view('admin.user.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
         $user = User::findOrFail($id);
        // Aturan validasi: email boleh sama jika milik user ini sendiri
        $rules = [
            'name'            => 'required|string|max:100',
            'email'           => 'required|email|unique:users,email,' . $user->id,
            'role'            => 'required|in:Admin,Pelanggan',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
        // Jika password diisi, maka wajib minimal 8 karakter dan dikonfirmasi
        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }
        $request->validate($rules, [
            'name.required'         => 'Nama wajib diisi!',
            'email.required'        => 'Email wajib diisi!',
            'email.unique'          => 'Email sudah terdaftar!',
            'role.required'         => 'Role wajib dipilih!',
            'role.in'               => 'Role harus Admin atau Pelanggan!',
            'password.min'          => 'Password minimal 8 karakter!',
            'password.confirmed'    => 'Konfirmasi password tidak cocok!',
            'profile_picture.image' => 'Photo profile harus berupa file gambar!',
            'profile_picture.mimes' => 'Format foto harus JPEG, PNG, JPG, atau WEBP!',
            'profile_picture.max'   => 'Ukuran foto maksimal 2 MB!',
        ]);
        $dataUpdate = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];
        // Hanya update password jika pengguna mengisi password baru
        if ($request->filled('password')) {
            $dataUpdate['password'] = Hash::make($request->password);
        }
        // Single File Upload: ganti foto profil jika ada file baru
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $dataUpdate['profile_picture'] = $request->file('profile_picture')->store('profile-pictures', 'public');
        }
        $user->update($dataUpdate);
        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);
        if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
            Storage::disk('public')->delete($user->profile_picture);
        }
        $user->delete();
        return redirect()->route('user.index')->with('success', 'Data user berhasil dihapus!');
    }
}
