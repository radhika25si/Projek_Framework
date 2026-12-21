<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\ProdukImage;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Produk::with('images')->latest();

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_produk', 'like', "%{$keyword}%")
                    ->orWhere('kode_produk', 'like', "%{$keyword}%")
                    ->orWhere('kategori', 'like', "%{$keyword}%");
            });
        }

        $data['dataProduk'] = $query->get();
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
     * Store a newly created resource in storage (with Multiple File Upload).
     */
    public function store(Request $request)
    {
        // 1. Validasi input form termasuk array multiple images
        $request->validate([
            'kode_produk' => 'required|string|max:30|unique:produk,kode_produk',
            'nama_produk' => 'required|string|max:150',
            'kategori'    => 'required|string|max:100',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'satuan'      => 'required|string|max:30',
            'deskripsi'   => 'nullable|string',
            'images'      => 'nullable|array|max:10',
            'images.*'    => 'image|mimes:jpeg,png,jpg,webp|max:2048',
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
            'images.array'         => 'Format input gambar tidak valid.',
            'images.max'           => 'Maksimal unggah 10 gambar per produk.',
            'images.*.image'       => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes'       => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'images.*.max'         => 'Ukuran masing-masing gambar maksimal 2 MB.',
        ]);

        // 2. Simpan data utama produk ke tabel produk
        $produk = Produk::create([
            'kode_produk' => strtoupper(trim($request->kode_produk)),
            'nama_produk' => trim($request->nama_produk),
            'kategori'    => trim($request->kategori),
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'satuan'      => trim($request->satuan),
            'deskripsi'   => $request->deskripsi,
        ]);

        // 3. Multiple File Upload: loop setiap file & simpan ke storage + tabel produk_images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('produk-images', 'public');

                $produk->images()->create([
                    'image_path'    => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('produk.index')->with('success', 'Penambahan Data Produk dan Gambar Berhasil!');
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
        $data['dataProduk'] = Produk::with('images')->findOrFail($id);
        return view('admin.produk.edit', $data);
    }

    /**
     * Update the specified resource in storage (mendukung tambah multiple gambar & hapus gambar terpilih).
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::with('images')->findOrFail($id);

        // Validasi input form update
        $request->validate([
            'kode_produk'     => 'required|string|max:30|unique:produk,kode_produk,' . $produk->produk_id . ',produk_id',
            'nama_produk'     => 'required|string|max:150',
            'kategori'        => 'required|string|max:100',
            'harga'           => 'required|numeric|min:0',
            'stok'            => 'required|integer|min:0',
            'satuan'          => 'required|string|max:30',
            'deskripsi'       => 'nullable|string',
            'images'          => 'nullable|array|max:10',
            'images.*'        => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer|exists:produk_images,id',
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
            'images.*.image'       => 'Setiap file yang diunggah harus berupa gambar.',
            'images.*.mimes'       => 'Format gambar harus JPEG, PNG, JPG, atau WEBP.',
            'images.*.max'         => 'Ukuran masing-masing gambar maksimal 2 MB.',
        ]);

        // 1. Update data utama produk
        $produk->update([
            'kode_produk' => strtoupper(trim($request->kode_produk)),
            'nama_produk' => trim($request->nama_produk),
            'kategori'    => trim($request->kategori),
            'harga'       => $request->harga,
            'stok'        => $request->stok,
            'satuan'      => trim($request->satuan),
            'deskripsi'   => $request->deskripsi,
        ]);

        // 2. Hapus gambar lama yang dicentang untuk dihapus
        if ($request->filled('delete_images')) {
            $imagesToDelete = $produk->images()->whereIn('id', $request->delete_images)->get();
            foreach ($imagesToDelete as $img) {
                if (Storage::disk('public')->exists($img->image_path)) {
                    Storage::disk('public')->delete($img->image_path);
                }
                $img->delete();
            }
        }

        // 3. Tambahkan multiple gambar baru jika diunggah
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('produk-images', 'public');

                $produk->images()->create([
                    'image_path'    => $path,
                    'original_name' => $file->getClientOriginalName(),
                ]);
            }
        }

        return redirect()->route('produk.index')->with('success', 'Perubahan Data Produk Berhasil!');
    }

    /**
     * Hapus satu gambar produk secara langsung.
     */
    public function destroyImage(ProdukImage $produkImage)
    {
        if (Storage::disk('public')->exists($produkImage->image_path)) {
            Storage::disk('public')->delete($produkImage->image_path);
        }

        $produkId = $produkImage->produk_id;
        $produkImage->delete();

        return redirect()->route('produk.edit', $produkId)
            ->with('success', 'Gambar produk berhasil dihapus!');
    }

    /**
     * Remove the specified resource from storage beserta seluruh file gambarnya.
     */
    public function destroy(string $id)
    {
        $produk = Produk::with('images')->findOrFail($id);

        foreach ($produk->images as $img) {
            if (Storage::disk('public')->exists($img->image_path)) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Data Produk dan Seluruh Gambarnya Berhasil Dihapus!');
    }
}
