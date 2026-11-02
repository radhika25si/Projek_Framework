<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Artikel;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArtikel = Artikel::count();
        $totalKategoriArtikel = DB::table('kategori_artikel')->count();
        $artikelsTerbaru = Artikel::with('kategori')->latest()->take(5)->get();

        return view('admin.dashboard', compact('totalArtikel', 'totalKategoriArtikel', 'artikelsTerbaru'));
    }
}
