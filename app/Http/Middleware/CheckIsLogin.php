<?php

namespace App\Http\Middleware;

use App\Models\Produk;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckIsLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            $routeName = $request->route()?->getName();

            if ($request->isMethod('POST') && in_array($routeName, ['keranjang.tambah', 'keranjang.beli'], true)) {
                $produkParam = $request->route('produk');
                $produkId = $produkParam instanceof Produk
                    ? (int) $produkParam->produk_id
                    : (int) $produkParam;

                $mode = $routeName === 'keranjang.beli' ? 'beli' : 'tambah';
                $jumlah = max(1, min(100, (int) $request->input('jumlah', 1)));

                if ($produkId > 0) {
                    session([
                        'pending_cart_action' => [
                            'produk_id' => $produkId,
                            'jumlah' => $jumlah,
                            'mode' => $mode,
                        ],
                    ]);
                }

                session([
                    'url.intended' => $mode === 'beli'
                        ? route('keranjang.index')
                        : route('beranda') . '#produk',
                ]);

                return redirect()->route('login')
                    ->withErrors('Silahkan login terlebih dahulu untuk memesan kue!')
                    ->with('error', 'Silahkan login terlebih dahulu untuk memesan kue!');
            }

            if ($request->isMethod('GET')) {
                return redirect()->guest(route('login'))
                    ->withErrors('Silahkan login terlebih dahulu!')
                    ->with('error', 'Silahkan login terlebih dahulu!');
            }

            return redirect()->route('login')
                ->withErrors('Silahkan login terlebih dahulu!')
                ->with('error', 'Silahkan login terlebih dahulu!');
        }

        return $next($request);
    }
}
