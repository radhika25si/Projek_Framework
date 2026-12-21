<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Kategori::query();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kategori', 'like', "%{$keyword}%")
                    ->orWhere('kode_kategori', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        $data['dataKategori'] = $query->get();
        return view('admin.kategori.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.kategori.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input form
        $request->validate([
            'kode_kategori' => 'required|string|max:20|unique:kategori,kode_kategori',
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'status'        => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.unique'   => 'Kode kategori sudah digunakan.',
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'status.required'        => 'Status kategori wajib dipilih.',
        ]);

        // Simpan data kategori ke database
        Kategori::create([
            'kode_kategori' => strtoupper(trim($request->kode_kategori)),
            'nama_kategori' => trim($request->nama_kategori),
            'deskripsi'     => $request->deskripsi,
            'status'        => $request->status,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Penambahan Data Kategori Berhasil!');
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
        $data['dataKategori'] = Kategori::findOrFail($id);
        return view('admin.kategori.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $kategori = Kategori::findOrFail($id);

        // Validasi input form update
        $request->validate([
            'kode_kategori' => 'required|string|max:20|unique:kategori,kode_kategori,' . $kategori->kategori_id . ',kategori_id',
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
            'status'        => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_kategori.required' => 'Kode kategori wajib diisi.',
            'kode_kategori.unique'   => 'Kode kategori sudah digunakan.',
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'status.required'        => 'Status kategori wajib dipilih.',
        ]);

        // Simpan perubahan ke database
        $kategori->update([
            'kode_kategori' => strtoupper(trim($request->kode_kategori)),
            'nama_kategori' => trim($request->nama_kategori),
            'deskripsi'     => $request->deskripsi,
            'status'        => $request->status,
        ]);

        return redirect()->route('kategori.index')->with('success', 'Perubahan Data Kategori Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', 'Data Kategori Berhasil Dihapus!');
    }
}
