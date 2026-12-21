<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use App\Models\Kategori;
use App\Models\KategoriArtikel;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();
        $totalStokProduk = (int) Produk::sum('stok');
        $totalKategori = Kategori::count();
        $totalPelanggan = Pelanggan::count();
        $totalUser = User::count();
        $totalArtikel = Artikel::count();
        $totalKategoriArtikel = DB::table('kategori_artikel')->count();
        $artikelsTerbaru = Artikel::with('kategori')->latest()->take(5)->get();

        $produkPerKategori = Produk::select(
            'kategori',
            DB::raw('COUNT(*) as jumlah_produk'),
            DB::raw('SUM(stok) as total_stok')
        )
            ->groupBy('kategori')
            ->orderByDesc('total_stok')
            ->get();

        $produkStokPrioritas = Produk::with('images')
            ->orderBy('stok', 'asc')
            ->latest()
            ->take(6)
            ->get();

        $kategoriArtikelRingkasan = KategoriArtikel::withCount('artikels')
            ->orderByDesc('artikels_count')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalStokProduk',
            'totalKategori',
            'totalPelanggan',
            'totalUser',
            'totalArtikel',
            'totalKategoriArtikel',
            'artikelsTerbaru',
            'produkPerKategori',
            'produkStokPrioritas',
            'kategoriArtikelRingkasan'
        ));
    }
}
