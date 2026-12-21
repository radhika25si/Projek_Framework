<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(CartService $cartService): View
    {
        $cart = $cartService->getCartData();

        if ($cart['pruned']) {
            session()->now('error', 'Beberapa produk di keranjang Anda sudah tidak tersedia dan telah dihapus.');
        }

        $user = Auth::user();
        $toko = config('toko');
        $todayDate = today()->toDateString();
        $defaultTanggalPo = now()->addDay()->toDateString();

        return view('customer.keranjang.index', compact(
            'cart',
            'user',
            'toko',
            'todayDate',
            'defaultTanggalPo'
        ));
    }

    public function add(Request $request, Produk $produk, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'nullable|integer|min:1|max:100',
        ], [
            'jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'jumlah.min' => 'Jumlah produk minimal 1.',
            'jumlah.max' => 'Jumlah produk maksimal 100.',
        ]);

        $jumlah = (int) ($validated['jumlah'] ?? 1);
        $result = $cartService->addItem($produk, $jumlah);

        if (! $result['ok']) {
            return redirect()->to(route('beranda') . '#produk')
                ->with('error', $result['message']);
        }

        return redirect()->to(route('beranda') . '#produk')
            ->with('success', "{$produk->nama_produk} berhasil ditambahkan ke keranjang.");
    }

    public function buyNow(Request $request, Produk $produk, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'nullable|integer|min:1|max:100',
        ], [
            'jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'jumlah.min' => 'Jumlah produk minimal 1.',
            'jumlah.max' => 'Jumlah produk maksimal 100.',
        ]);

        $jumlah = (int) ($validated['jumlah'] ?? 1);
        $result = $cartService->addItem($produk, $jumlah);

        if (! $result['ok']) {
            return redirect()->route('keranjang.index')
                ->with('error', $result['message']);
        }

        return redirect()->route('keranjang.index')
            ->with('success', "{$produk->nama_produk} ditambahkan ke keranjang. Silakan lengkapi detail pesanan.");
    }

    public function update(Request $request, Produk $produk, CartService $cartService): RedirectResponse
    {
        $validated = $request->validate([
            'jumlah' => 'required|integer|min:1|max:100',
        ], [
            'jumlah.required' => 'Jumlah produk wajib diisi.',
            'jumlah.integer' => 'Jumlah produk harus berupa angka.',
            'jumlah.min' => 'Jumlah produk minimal 1.',
            'jumlah.max' => 'Jumlah produk maksimal 100.',
        ]);

        $result = $cartService->updateItem($produk, (int) $validated['jumlah']);

        if (! $result['ok']) {
            return redirect()->route('keranjang.index')
                ->with('error', $result['message']);
        }

        return redirect()->route('keranjang.index')
            ->with('success', "Jumlah {$produk->nama_produk} berhasil diperbarui.");
    }

    public function remove(int $produk, CartService $cartService): RedirectResponse
    {
        $cartService->removeItem($produk);

        return redirect()->route('keranjang.index')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
