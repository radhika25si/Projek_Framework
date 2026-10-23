<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['dataProduk'] = Produk::all();
        return view('admin.produk.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input form
        $request->validate([
            'kode_produk' => 'required|string|max:30|unique:produk,kode_produk',
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:30',
            'deskripsi'   => 'nullable|string',
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique'   => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori produk wajib dipilih/diisi.',
            'harga.required'       => 'Harga produk wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok produk wajib diisi.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'satuan.required'      => 'Satuan produk wajib diisi.',
        ]);

        // Simpan data produk ke database
        Produk::create([
            'kode_produk' => strtoupper(trim($request->kode_produk)),
            'nama_produk' => trim($request->nama_produk),
            'kategori'    => trim($request->kategori),
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'satuan'      => trim($request->satuan),
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('produk.index')->with('success', 'Penambahan Data Produk Berhasil!');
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
        $data['dataProduk'] = Produk::findOrFail($id);
        return view('admin.produk.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        // Validasi input form update
        $request->validate([
            'kode_produk' => 'required|string|max:30|unique:produk,kode_produk,' . $produk->produk_id . ',produk_id',
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:30',
            'deskripsi'   => 'nullable|string',
        ], [
            'kode_produk.required' => 'Kode produk wajib diisi.',
            'kode_produk.unique'   => 'Kode produk sudah digunakan.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'kategori.required'    => 'Kategori produk wajib dipilih/diisi.',
            'harga.required'       => 'Harga produk wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'stok.required'        => 'Stok produk wajib diisi.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'satuan.required'      => 'Satuan produk wajib diisi.',
        ]);

        // Simpan perubahan ke database
        $produk->update([
            'kode_produk' => strtoupper(trim($request->kode_produk)),
            'nama_produk' => trim($request->nama_produk),
            'kategori'    => trim($request->kategori),
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'satuan'      => trim($request->satuan),
            'deskripsi'   => $request->deskripsi,
        ]);

        return redirect()->route('produk.index')->with('success', 'Perubahan Data Produk Berhasil!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data Produk Berhasil Dihapus!');
    }
}
