<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Produk;
use App\Models\Artikel;
use App\Models\Pesanan;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin.*', function ($view) {
            $pendingPesananCount = 0;

            try {
                if (Schema::hasTable('pesanan')) {
                    $pendingPesananCount = Pesanan::where('status_pesanan', Pesanan::STATUS_MENUNGGU_KONFIRMASI)->count();
                }
            } catch (\Throwable $e) {
                $pendingPesananCount = 0;
            }

            $view->with('pendingPesananCount', $pendingPesananCount);
        });

        View::composer('layouts.admin.header', function ($view) {
            $notifications = [];

            try {
                if (Schema::hasTable('pesanan')) {
                    $pendingOrderCount = Pesanan::where('status_pesanan', Pesanan::STATUS_MENUNGGU_KONFIRMASI)->count();
                    if ($pendingOrderCount > 0) {
                        $notifications[] = [
                            'route' => route('admin.pesanan.index', ['filter' => 'perlu_konfirmasi']),
                            'icon' => 'shopping-bag',
                            'tone' => 'warning',
                            'title' => $pendingOrderCount . ' Pesanan Menunggu Konfirmasi',
                            'subtitle' => 'Segera tinjau dan jadwalkan pesanan masuk dari pelanggan.',
                        ];
                    }
                }

                if (Schema::hasTable('produk')) {
                    $lowStockCount = Produk::where('stok', '<=', 10)->count();
                    if ($lowStockCount > 0) {
                        $notifications[] = [
                            'route' => route('produk.index'),
                            'icon' => 'package',
                            'tone' => 'warning',
                            'title' => $lowStockCount . ' Produk Stok Menipis / Habis',
                            'subtitle' => 'Periksa stok produk dengan jumlah 10 atau kurang.',
                        ];
                    }
                }

                if (Schema::hasTable('artikel')) {
                    $draftCount = Artikel::where('status', 'Draft')->count();
                    if ($draftCount > 0) {
                        $notifications[] = [
                            'route' => route('artikel.index', ['status' => 'Draft']),
                            'icon' => 'file-text',
                            'tone' => 'info',
                            'title' => $draftCount . ' Artikel Masih Draft',
                            'subtitle' => 'Tinjau dan publikasikan artikel yang belum tayang.',
                        ];
                    }
                }
            } catch (\Throwable $e) {
                $notifications = [];
            }

            $view->with('adminNotifications', $notifications);
        });
    }
}
