<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Support\WhatsAppHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PesananPelangganController extends Controller
{
    public function index(): View
    {
        $pesanans = Auth::user()
            ->pesanan()
            ->with('details')
            ->latest()
            ->get();

        return view('customer.pesanan.index', compact('pesanans'));
    }

    public function nota(Pesanan $pesanan): View
    {
        $user = Auth::user();
        if ((int) $pesanan->user_id !== (int) $user->id && $user->role !== 'Admin') {
            abort(403, 'Anda tidak memiliki akses ke nota pesanan ini.');
        }

        $pesanan->load('details.produk');
        $waConfirmUrl = WhatsAppHelper::customerNotaUrl($pesanan);
        $toko = config('toko');

        return view('customer.pesanan.nota', compact('pesanan', 'waConfirmUrl', 'toko'));
    }
}
