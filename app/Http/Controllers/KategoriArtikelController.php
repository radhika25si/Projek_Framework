<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * CRUD 2: Menggunakan QUERY BUILDER (DB::table)
 * Fokus eksplorasi:
 * - DB::table()
 * - leftJoin ke tabel artikel
 * - where & nested where (closure)
 * - Raw expression (COUNT) & grouping
 */
class KategoriArtikelController extends Controller
{
    /**
     * Tampilkan daftar kategori artikel.
     * Menggunakan Query Builder dengan leftJoin dan nested where.
     */
    public function index(Request $request)
    {
        // 1. Query Builder dasar dengan leftJoin untuk menghitung relasi artikel
        $query = DB::table('kategori_artikel')
            ->leftJoin('artikel', 'artikel.kategori_artikel_id', '=', 'kategori_artikel.id')
            ->select(
                'kategori_artikel.id',
                'kategori_artikel.nama_kategori',
                'kategori_artikel.slug',
                'kategori_artikel.deskripsi',
                'kategori_artikel.created_at',
                'kategori_artikel.updated_at',
                DB::raw('COUNT(artikel.id) as total_artikel')
            )
            ->groupBy(
                'kategori_artikel.id',
                'kategori_artikel.nama_kategori',
                'kategori_artikel.slug',
                'kategori_artikel.deskripsi',
                'kategori_artikel.created_at',
                'kategori_artikel.updated_at'
            );

        // 2. FOKUS EKSPLORASI: NESTED WHERE
        // Menggunakan nested where (closure) agar kondisi OR di dalam kurung:
        // WHERE (nama_kategori LIKE ? OR deskripsi LIKE ?)
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kategori_artikel.nama_kategori', 'like', "%{$keyword}%")
                    ->orWhere('kategori_artikel.deskripsi', 'like', "%{$keyword}%");
            });
        }

        // 3. Eksekusi query dengan pagination
        $dataKategori = $query->orderBy('kategori_artikel.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori-artikel.index', compact('dataKategori'));
    }

    /**
     * Form tambah kategori artikel baru.
     */
    public function create()
    {
        return view('admin.kategori-artikel.create');
    }

    /**
     * Simpan kategori artikel baru ke database via Query Builder.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori artikel wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
        ]);

        $slug = Str::slug($request->nama_kategori);
        // Pastikan slug unik
        $cekSlug = DB::table('kategori_artikel')->where('slug', $slug)->exists();
        if ($cekSlug) {
            $slug .= '-' . time();
        }

        // Simpan menggunakan Query Builder DB::table()->insert()
        DB::table('kategori_artikel')->insert([
            'nama_kategori' => trim($request->nama_kategori),
            'slug'          => $slug,
            'deskripsi'     => $request->deskripsi,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return redirect()->route('kategori-artikel.index')
            ->with('success', 'Kategori artikel berhasil ditambahkan via Query Builder!');
    }

    /**
     * Form edit kategori artikel.
     */
    public function edit(string $id)
    {
        // Ambil data via Query Builder: first()
        $kategori = DB::table('kategori_artikel')->where('id', $id)->first();

        if (!$kategori) {
            return redirect()->route('kategori-artikel.index')
                ->with('error', 'Kategori artikel tidak ditemukan!');
        }

        return view('admin.kategori-artikel.edit', compact('kategori'));
    }

    /**
     * Update kategori artikel via Query Builder.
     */
    public function update(Request $request, string $id)
    {
        $kategori = DB::table('kategori_artikel')->where('id', $id)->first();
        if (!$kategori) {
            return redirect()->route('kategori-artikel.index')
                ->with('error', 'Kategori artikel tidak ditemukan!');
        }

        $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ], [
            'nama_kategori.required' => 'Nama kategori artikel wajib diisi.',
        ]);

        $slug = Str::slug($request->nama_kategori);
        // Cek jika slug bentrok dengan data lain
        $cekSlug = DB::table('kategori_artikel')
            ->where('slug', $slug)
            ->where('id', '!=', $id)
            ->exists();
        if ($cekSlug) {
            $slug .= '-' . time();
        }

        // Update via Query Builder: DB::table()->where()->update()
        DB::table('kategori_artikel')
            ->where('id', $id)
            ->update([
                'nama_kategori' => trim($request->nama_kategori),
                'slug'          => $slug,
                'deskripsi'     => $request->deskripsi,
                'updated_at'    => now(),
            ]);

        return redirect()->route('kategori-artikel.index')
            ->with('success', 'Kategori artikel berhasil diupdate via Query Builder!');
    }

    /**
     * Hapus kategori artikel via Query Builder.
     */
    public function destroy(string $id)
    {
        // Hapus via Query Builder: DB::table()->where()->delete()
        $deleted = DB::table('kategori_artikel')->where('id', $id)->delete();

        if ($deleted) {
            return redirect()->route('kategori-artikel.index')
                ->with('success', 'Kategori artikel dan artikel di dalamnya berhasil dihapus!');
        }

        return redirect()->route('kategori-artikel.index')
            ->with('error', 'Gagal menghapus kategori artikel.');
    }
}
