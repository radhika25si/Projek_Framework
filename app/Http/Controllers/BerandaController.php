<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Produk;
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Eloquent ORM: with('kategori') + nested WHERE
        $artikelQuery = Artikel::with('kategori')->where('status', 'Publish');

        if ($request->filled('q_artikel')) {
            $keyword = trim($request->q_artikel);
            $artikelQuery->where(function ($sub) use ($keyword) {
                $sub->where('judul', 'like', "%{$keyword}%")
                    ->orWhere('ringkasan', 'like', "%{$keyword}%")
                    ->orWhere('konten', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori')) {
            $slugKategori = $request->kategori;
            $artikelQuery->whereHas('kategori', function ($q) use ($slugKategori) {
                $q->where('slug', $slugKategori);
            });
        }

        $artikels = $artikelQuery->latest()->take(6)->get();

        // 2. Query Builder: leftJoin + COUNT + groupBy
        $kategoriArtikel = DB::table('kategori_artikel')
            ->leftJoin('artikel', function ($join) {
                $join->on('artikel.kategori_artikel_id', '=', 'kategori_artikel.id')
                     ->where('artikel.status', '=', 'Publish');
            })
            ->select(
                'kategori_artikel.id',
                'kategori_artikel.nama_kategori',
                'kategori_artikel.slug',
                'kategori_artikel.deskripsi',
                DB::raw('COUNT(artikel.id) as total_artikel')
            )
            ->groupBy(
                'kategori_artikel.id',
                'kategori_artikel.nama_kategori',
                'kategori_artikel.slug',
                'kategori_artikel.deskripsi'
            )
            ->orderBy('kategori_artikel.nama_kategori', 'asc')
            ->get();

        // 3. Eloquent ORM: Ambil daftar produk beserta seluruh gambar (Multiple Upload)
        $produks = Produk::with('images')->latest()->get();

        if ($request->boolean('ajax_artikel')) {
            return view('guest.partials.artikel-dynamic', compact('artikels', 'kategoriArtikel'));
        }

        return view('guest.beranda', compact('artikels', 'kategoriArtikel', 'produks'));
    }
}
