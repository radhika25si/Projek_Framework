<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Support\Str;

/**
 * CRUD 1: Menggunakan ELOQUENT ORM
 * Fokus eksplorasi:
 * - Model relationship: $this->belongsTo() pada Model Artikel
 * - Eager Loading: Artikel::with('kategori')
 * - Query scope / nested where pada Eloquent: where(function ($q) { ... })
 * - Mass assignment: Artikel::create(), $artikel->update(), $artikel->delete()
 */
class ArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel di admin panel menggunakan Eloquent ORM.
     */
    public function index(Request $request)
    {
        // 1. Eager Loading relasi kategori dengan method with('kategori')
        $query = Artikel::with('kategori');

        // 2. FOKUS EKSPLORASI: Filter & NESTED WHERE pada Eloquent ORM
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%")
                    ->orWhere('penulis', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan kategori jika dipilih
        if ($request->filled('kategori_id')) {
            $query->where('kategori_artikel_id', $request->kategori_id);
        }

        // Filter status publish / draft
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $dataArtikel = $query->latest()->paginate(10)->withQueryString();
        $kategoriList = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();

        return view('admin.artikel.index', compact('dataArtikel', 'kategoriList'));
    }

    /**
     * Form tambah artikel baru.
     */
    public function create()
    {
        $kategoriList = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();
        return view('admin.artikel.create', compact('kategoriList'));
    }

    /**
     * Simpan artikel baru menggunakan Eloquent ORM: Artikel::create().
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul'               => 'required|string|max:200',
            'kategori_artikel_id' => 'required|exists:kategori_artikel,id',
            'ringkasan'           => 'nullable|string|max:500',
            'konten'              => 'required|string',
            'penulis'             => 'required|string|max:100',
            'status'              => 'required|in:Publish,Draft',
            'gambar'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul.required'               => 'Judul artikel wajib diisi.',
            'kategori_artikel_id.required' => 'Pilih salah satu kategori artikel.',
            'kategori_artikel_id.exists'   => 'Kategori yang dipilih tidak valid.',
            'konten.required'              => 'Konten artikel wajib diisi.',
            'penulis.required'             => 'Nama penulis wajib diisi.',
        ]);

        $slug = Str::slug($request->judul);
        if (Artikel::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        // Handle upload gambar jika ada
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/artikel'), $filename);
            $gambarPath = 'uploads/artikel/' . $filename;
        }

        // Simpan menggunakan Eloquent ORM create()
        Artikel::create([
            'kategori_artikel_id' => $request->kategori_artikel_id,
            'judul'               => trim($request->judul),
            'slug'                => $slug,
            'ringkasan'           => $request->ringkasan ?: Str::limit(strip_tags($request->konten), 160),
            'konten'              => $request->konten,
            'penulis'             => trim($request->penulis),
            'status'              => $request->status,
            'gambar'              => $gambarPath,
        ]);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan via Eloquent ORM!');
    }

    /**
     * Form edit artikel.
     */
    public function edit(string $id)
    {
        // Cari data menggunakan Eloquent ORM findOrFail()
        $artikel = Artikel::findOrFail($id);
        $kategoriList = KategoriArtikel::orderBy('nama_kategori', 'asc')->get();

        return view('admin.artikel.edit', compact('artikel', 'kategoriList'));
    }

    /**
     * Update artikel menggunakan Eloquent ORM: $artikel->update().
     */
    public function update(Request $request, string $id)
    {
        $artikel = Artikel::findOrFail($id);

        $request->validate([
            'judul'               => 'required|string|max:200',
            'kategori_artikel_id' => 'required|exists:kategori_artikel,id',
            'ringkasan'           => 'nullable|string|max:500',
            'konten'              => 'required|string',
            'penulis'             => 'required|string|max:100',
            'status'              => 'required|in:Publish,Draft',
            'gambar'              => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'judul.required'               => 'Judul artikel wajib diisi.',
            'kategori_artikel_id.required' => 'Pilih salah satu kategori artikel.',
        ]);

        $slug = Str::slug($request->judul);
        $cekSlug = Artikel::where('slug', $slug)->where('id', '!=', $artikel->id)->exists();
        if ($cekSlug) {
            $slug .= '-' . time();
        }

        $gambarPath = $artikel->gambar;
        if ($request->hasFile('gambar')) {
            // Hapus file lama jika ada
            if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
                @unlink(public_path($artikel->gambar));
            }
            $file = $request->file('gambar');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/artikel'), $filename);
            $gambarPath = 'uploads/artikel/' . $filename;
        }

        // Update menggunakan Eloquent ORM update()
        $artikel->update([
            'kategori_artikel_id' => $request->kategori_artikel_id,
            'judul'               => trim($request->judul),
            'slug'                => $slug,
            'ringkasan'           => $request->ringkasan ?: Str::limit(strip_tags($request->konten), 160),
            'konten'              => $request->konten,
            'penulis'             => trim($request->penulis),
            'status'              => $request->status,
            'gambar'              => $gambarPath,
        ]);

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil diupdate via Eloquent ORM!');
    }

    /**
     * Hapus artikel menggunakan Eloquent ORM: $artikel->delete().
     */
    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar && file_exists(public_path($artikel->gambar))) {
            @unlink(public_path($artikel->gambar));
        }

        // Delete via Eloquent
        $artikel->delete();

        return redirect()->route('artikel.index')
            ->with('success', 'Artikel berhasil dihapus via Eloquent ORM!');
    }
}
