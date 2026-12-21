<?php

namespace Tests\Feature;

use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class PesananFlowTest extends TestCase
{
    use RefreshDatabase;

    private int $produkCounter = 1;

    private function createProduk(array $overrides = []): Produk
    {
        $seq = $this->produkCounter++;

        return Produk::create(array_merge([
            'kode_produk' => 'TEST-' . str_pad((string) $seq, 3, '0', STR_PAD_LEFT),
            'nama_produk' => 'Kue Uji ' . $seq,
            'kategori' => 'Brownies & Cake',
            'harga' => 75000,
            'stok' => 10,
            'satuan' => 'Box',
            'deskripsi' => 'Kue uji berkualitas.',
        ], $overrides));
    }

    private function createPelanggan(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'Pelanggan',
            'password' => 'password123',
        ], $overrides));
    }

    private function createAdmin(array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'Admin',
            'password' => 'password123',
        ], $overrides));
    }

    private function assertNoForbiddenText(TestResponse $response): void
    {
        $this->assertFalse(
            str_contains(mb_strtolower((string) $response->getContent()), 'menunggu persetujuan'),
            'Response HTML tidak boleh mengandung frasa terlarang "menunggu persetujuan".'
        );
    }

    private function createOrderWithItems(User $user, array $items, array $pesananOverrides = []): Pesanan
    {
        $hasPo = collect($items)->contains(fn (array $item) => ($item['tipe_item'] ?? Pesanan::TIPE_READY) === Pesanan::TIPE_PO);
        $totalHarga = collect($items)->sum(fn (array $item) => (int) $item['harga_satuan'] * (int) $item['jumlah']);

        $pesanan = Pesanan::create(array_merge([
            'kode_pesanan' => Pesanan::generateKodePesanan(),
            'user_id' => $user->id,
            'nama_penerima' => $user->name,
            'no_wa' => '081234567890',
            'tipe_pesanan' => $hasPo ? Pesanan::TIPE_PO : Pesanan::TIPE_READY,
            'metode_pengambilan' => Pesanan::PENGAMBILAN_ANTAR,
            'alamat_antar' => 'Jl. Mawar No. 10',
            'tanggal_dibutuhkan' => today()->toDateString(),
            'waktu_dibutuhkan' => 'Secepatnya',
            'metode_pembayaran' => Pesanan::PEMBAYARAN_BAYAR_DI_TEMPAT,
            'status_pesanan' => Pesanan::STATUS_MENUNGGU_KONFIRMASI,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
            'total_harga' => $totalHarga,
            'stok_dikurangi' => false,
        ], $pesananOverrides));

        foreach ($items as $item) {
            /** @var Produk $produk */
            $produk = $item['produk'];
            $jumlah = (int) $item['jumlah'];
            $hargaSatuan = (int) $item['harga_satuan'];

            $pesanan->details()->create([
                'produk_id' => $produk->produk_id,
                'nama_produk' => $produk->nama_produk,
                'harga_satuan' => $hargaSatuan,
                'jumlah' => $jumlah,
                'subtotal' => $hargaSatuan * $jumlah,
                'tipe_item' => $item['tipe_item'] ?? ($produk->isReadyStock() ? Pesanan::TIPE_READY : Pesanan::TIPE_PO),
            ]);
        }

        return $pesanan->load('details');
    }

    public function test_guest_accessing_cart_checkout_and_orders_is_redirected_to_login(): void
    {
        $produk = $this->createProduk(['stok' => 5]);

        $this->get(route('keranjang.index'))->assertRedirect(route('login'));
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
        $this->get(route('pesanan-saya.index'))->assertRedirect(route('login'));
        $this->post(route('keranjang.tambah', $produk->produk_id), ['jumlah' => 1])->assertRedirect(route('login'));
        $this->post(route('keranjang.beli', $produk->produk_id), ['jumlah' => 2])->assertRedirect(route('login'));
    }

    public function test_standard_login_after_beli_langsung_returns_to_keranjang_with_item_in_cart(): void
    {
        $produk = $this->createProduk(['nama_produk' => 'Brownies Kukus', 'stok' => 8, 'harga' => 60000]);
        $pelanggan = $this->createPelanggan(['email' => 'pembeli@berkahkue.com']);

        $this->post(route('keranjang.beli', $produk->produk_id), ['jumlah' => 2])
            ->assertRedirect(route('login'));

        $loginResponse = $this->post(route('auth.login'), [
            'email' => $pelanggan->email,
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('keranjang.index'));
        $this->assertAuthenticatedAs($pelanggan);

        $keranjang = session(CartService::SESSION_KEY);
        $this->assertIsArray($keranjang);
        $this->assertSame(2, $keranjang[$produk->produk_id]['jumlah'] ?? null);

        $cartPage = $this->get(route('keranjang.index'));
        $cartPage->assertOk();
        $cartPage->assertSee('Brownies Kukus');
        $cartPage->assertSee('Rp 120.000');
        $this->assertNoForbiddenText($cartPage);
    }

    public function test_standard_login_after_guest_keranjang_get_redirects_back_to_keranjang(): void
    {
        $pelanggan = $this->createPelanggan(['email' => 'intended@berkahkue.com']);

        $this->get(route('keranjang.index'))->assertRedirect(route('login'));

        $this->post(route('auth.login'), [
            'email' => $pelanggan->email,
            'password' => 'password123',
        ])->assertRedirect(route('keranjang.index'));
    }

    public function test_google_socialite_callback_after_beli_langsung_returns_to_keranjang_with_item(): void
    {
        $produk = $this->createProduk(['nama_produk' => 'Tiramisu Box', 'stok' => 4, 'harga' => 55000]);

        $this->post(route('keranjang.beli', $produk->produk_id), ['jumlah' => 1])
            ->assertRedirect(route('login'));

        $googleUser = Mockery::mock();
        $googleUser->shouldReceive('getName')->andReturn('Pelanggan Google');
        $googleUser->shouldReceive('getEmail')->once()->andReturn('google.buyer@berkahkue.com');

        $provider = Mockery::mock();
        $provider->shouldReceive('user')->once()->andReturn($googleUser);

        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($provider);

        $response = $this->get(route('google.callback'));

        $response->assertRedirect(route('keranjang.index'));
        $this->assertAuthenticated();
        $this->assertSame(1, session(CartService::SESSION_KEY)[$produk->produk_id]['jumlah'] ?? null);

        $cartPage = $this->get(route('keranjang.index'));
        $cartPage->assertOk();
        $cartPage->assertSee('Tiramisu Box');
    }

    public function test_beranda_displays_ready_stock_and_preorder_badges_without_forbidden_text(): void
    {
        $this->createProduk(['nama_produk' => 'Kue Ready Hari Ini', 'stok' => 7]);
        $this->createProduk(['nama_produk' => 'Kue Custom PO', 'stok' => 0]);

        $response = $this->get(route('beranda'));

        $response->assertOk();
        $response->assertSee('Kue Ready Hari Ini');
        $response->assertSee('Ready Stock');
        $response->assertSee('Kue Custom PO');
        $response->assertSee('Pre-Order (PO)');
        $this->assertNoForbiddenText($response);
    }

    public function test_checkout_pure_ready_stock_creates_order_and_updates_user_autofill_data(): void
    {
        $pelanggan = $this->createPelanggan([
            'name' => 'Siti Aisyah',
            'no_wa' => null,
            'alamat' => null,
        ]);
        $readyProduk = $this->createProduk([
            'nama_produk' => 'Bolu Pandan Ready',
            'harga' => 65000,
            'stok' => 10,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('keranjang.beli', $readyProduk->produk_id), ['jumlah' => 2])
            ->assertRedirect(route('keranjang.index'));

        $checkoutResponse = $this->actingAs($pelanggan)->post(route('checkout.store'), [
            'nama_penerima' => 'Siti Aisyah',
            'no_wa' => '081298765432',
            'metode_pengambilan' => 'antar',
            'alamat_antar' => 'Jl. Melati No. 88, Pekanbaru',
            'tanggal_dibutuhkan' => today()->addDays(2)->toDateString(), // server forces today for Ready Stock
            'waktu_dibutuhkan' => 'Siang (11.00 - 15.00)',
            'metode_pembayaran' => 'bayar_di_tempat',
            'catatan' => 'Tolong potong rapi',
        ]);

        $pesanan = Pesanan::with('details')->first();
        $this->assertNotNull($pesanan);
        $checkoutResponse->assertRedirect(route('pesanan.nota', $pesanan->kode_pesanan));

        $this->assertSame($pelanggan->id, $pesanan->user_id);
        $this->assertSame(Pesanan::TIPE_READY, $pesanan->tipe_pesanan);
        $this->assertSame(Pesanan::STATUS_MENUNGGU_KONFIRMASI, $pesanan->status_pesanan);
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS, $pesanan->status_pembayaran);
        $this->assertSame(today()->toDateString(), $pesanan->tanggal_dibutuhkan->toDateString());
        $this->assertSame(Pesanan::PENGAMBILAN_ANTAR, $pesanan->metode_pengambilan);
        $this->assertSame('Jl. Melati No. 88, Pekanbaru', $pesanan->alamat_antar);
        $this->assertSame(130000, $pesanan->total_harga);
        $this->assertFalse($pesanan->stok_dikurangi);

        // Ready stock belum dikurangi sebelum dikonfirmasi admin
        $this->assertSame(10, $readyProduk->fresh()->stok);

        // Cart cleared
        $this->assertEmpty(session(CartService::SESSION_KEY));

        // Repeat-order auto-fill saved on user
        $pelanggan->refresh();
        $this->assertSame('081298765432', $pelanggan->no_wa);
        $this->assertSame('Jl. Melati No. 88, Pekanbaru', $pelanggan->alamat);

        // Auto-fill rendered on next /keranjang visit
        $this->post(route('keranjang.beli', $readyProduk->produk_id), ['jumlah' => 1]);
        $repeatCartPage = $this->get(route('keranjang.index'));
        $repeatCartPage->assertOk();
        $repeatCartPage->assertSee('value="081298765432"', false);
        $repeatCartPage->assertSee('Jl. Melati No. 88, Pekanbaru');
    }

    public function test_checkout_pure_po_jemput_clears_alamat_antar_and_stores_selected_date(): void
    {
        $pelanggan = $this->createPelanggan([
            'no_wa' => '081111222333',
            'alamat' => 'Jl. Lama No. 1',
        ]);
        $poProduk = $this->createProduk([
            'nama_produk' => 'Birthday Cake Custom',
            'harga' => 250000,
            'stok' => 0,
        ]);

        $this->actingAs($pelanggan)
            ->post(route('keranjang.beli', $poProduk->produk_id), ['jumlah' => 1])
            ->assertRedirect(route('keranjang.index'));

        $targetDate = today()->addDays(3)->toDateString();

        $response = $this->actingAs($pelanggan)->post(route('checkout.store'), [
            'nama_penerima' => 'Rina Putri',
            'no_wa' => '081111222333',
            'metode_pengambilan' => 'jemput',
            'alamat_antar' => 'Jl. Lama No. 1', // auto-filled in form, must become null for jemput
            'tanggal_dibutuhkan' => $targetDate,
            'waktu_dibutuhkan' => 'Pagi (08.00 - 11.00)',
            'metode_pembayaran' => 'transfer',
        ]);

        $pesanan = Pesanan::with('details')->first();
        $this->assertNotNull($pesanan);
        $response->assertRedirect(route('pesanan.nota', $pesanan->kode_pesanan));

        $this->assertSame(Pesanan::TIPE_PO, $pesanan->tipe_pesanan);
        $this->assertSame($targetDate, $pesanan->tanggal_dibutuhkan->toDateString());
        $this->assertSame(Pesanan::PENGAMBILAN_JEMPUT, $pesanan->metode_pengambilan);
        $this->assertNull($pesanan->alamat_antar);
        $this->assertSame(Pesanan::PEMBAYARAN_TRANSFER, $pesanan->metode_pembayaran);
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS, $pesanan->status_pembayaran);
        $this->assertSame(Pesanan::TIPE_PO, $pesanan->details->first()->tipe_item);
    }

    public function test_checkout_mixed_cart_sets_pesanan_po_while_preserving_per_item_tipe(): void
    {
        $pelanggan = $this->createPelanggan();
        $readyProduk = $this->createProduk(['nama_produk' => 'Croissant Ready', 'harga' => 25000, 'stok' => 12]);
        $poProduk = $this->createProduk(['nama_produk' => 'Lapis Legit PO', 'harga' => 150000, 'stok' => 0]);

        $this->actingAs($pelanggan)
            ->post(route('keranjang.tambah', $readyProduk->produk_id), ['jumlah' => 2])
            ->assertRedirect(route('beranda') . '#produk');

        $this->actingAs($pelanggan)
            ->post(route('keranjang.beli', $poProduk->produk_id), ['jumlah' => 1])
            ->assertRedirect(route('keranjang.index'));

        $targetDate = today()->addDays(2)->toDateString();

        $this->actingAs($pelanggan)->post(route('checkout.store'), [
            'nama_penerima' => $pelanggan->name,
            'no_wa' => '081345678901',
            'metode_pengambilan' => 'antar',
            'alamat_antar' => 'Jl. Sudirman No. 45',
            'tanggal_dibutuhkan' => $targetDate,
            'waktu_dibutuhkan' => 'Sore (15.00 - 18.00)',
            'metode_pembayaran' => 'bayar_di_tempat',
        ])->assertRedirect();

        $pesanan = Pesanan::with('details')->first();
        $this->assertNotNull($pesanan);
        $this->assertSame(Pesanan::TIPE_PO, $pesanan->tipe_pesanan);
        $this->assertSame(200000, $pesanan->total_harga);

        $readyDetail = $pesanan->details->firstWhere('produk_id', $readyProduk->produk_id);
        $poDetail = $pesanan->details->firstWhere('produk_id', $poProduk->produk_id);

        $this->assertNotNull($readyDetail);
        $this->assertNotNull($poDetail);
        $this->assertSame(Pesanan::TIPE_READY, $readyDetail->tipe_item);
        $this->assertSame(Pesanan::TIPE_PO, $poDetail->tipe_item);
    }

    public function test_nota_pesanan_and_pesanan_saya_render_po_wa_link_and_enforce_owner_authorization(): void
    {
        $owner = $this->createPelanggan(['name' => 'Pemilik Order']);
        $otherPelanggan = $this->createPelanggan(['name' => 'Pelanggan Lain']);
        $poProduk = $this->createProduk(['nama_produk' => 'Kue Tart PO', 'harga' => 180000, 'stok' => 0]);

        $pesanan = $this->createOrderWithItems($owner, [
            ['produk' => $poProduk, 'harga_satuan' => 180000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tanggal_dibutuhkan' => today()->addDay()->toDateString(),
        ]);

        // Owner sees Nota Pesanan with Pre-Order (PO), wa.me link, and no forbidden phrase
        $notaResponse = $this->actingAs($owner)->get(route('pesanan.nota', $pesanan->kode_pesanan));
        $notaResponse->assertOk();
        $notaResponse->assertSee($pesanan->kode_pesanan);
        $notaResponse->assertSee('Pre-Order (PO)');
        $notaResponse->assertSee('https://wa.me/' . config('toko.no_wa'), false);
        $this->assertNoForbiddenText($notaResponse);

        // Owner sees Pesanan Saya with Pre-Order (PO) and no forbidden phrase
        $indexResponse = $this->actingAs($owner)->get(route('pesanan-saya.index'));
        $indexResponse->assertOk();
        $indexResponse->assertSee($pesanan->kode_pesanan);
        $indexResponse->assertSee('Pre-Order (PO)');
        $this->assertNoForbiddenText($indexResponse);

        // Non-owner Pelanggan gets 403
        $this->actingAs($otherPelanggan)
            ->get(route('pesanan.nota', $pesanan->kode_pesanan))
            ->assertStatus(403);
    }

    public function test_non_admin_cannot_access_admin_pesanan_routes(): void
    {
        $pelanggan = $this->createPelanggan();
        $readyProduk = $this->createProduk(['stok' => 5]);
        $pesanan = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_READY],
        ]);

        $this->actingAs($pelanggan);

        $this->get(route('admin.pesanan.index'))->assertStatus(403);
        $this->get(route('admin.pesanan.show', $pesanan->id))->assertStatus(403);
        $this->patch(route('admin.pesanan.status', $pesanan->id), [
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
        ])->assertStatus(403);
        $this->patch(route('admin.pesanan.pembayaran', $pesanan->id), [
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_LUNAS,
        ])->assertStatus(403);
        $this->patch(route('admin.pesanan.tanggal', $pesanan->id), [
            'tanggal_dibutuhkan' => today()->addDay()->toDateString(),
        ])->assertStatus(403);
    }

    public function test_admin_sidebar_renders_active_pesanan_link_and_preserves_pembelian(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.pesanan.index'));

        $response->assertOk();
        $response->assertSee('href="' . route('admin.pesanan.index') . '"', false);
        $response->assertSee('class="active" href="' . route('admin.pesanan.index') . '"', false);
        $response->assertSee('Pesanan');
        $response->assertSee('Pembelian');
        $response->assertSee('sidebar-item-disabled', false);
    }

    public function test_admin_queue_filters_return_expected_orders(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $produk = $this->createProduk(['stok' => 20]);

        $orderTodayPending = $this->createOrderWithItems($pelanggan, [
            ['produk' => $produk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_READY],
        ], [
            'nama_penerima' => 'Filter Today Pending',
            'tanggal_dibutuhkan' => today()->toDateString(),
            'status_pesanan' => Pesanan::STATUS_MENUNGGU_KONFIRMASI,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
        ]);

        $orderTomorrowScheduledPaid = $this->createOrderWithItems($pelanggan, [
            ['produk' => $produk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'nama_penerima' => 'Filter Tomorrow Paid',
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'tanggal_dibutuhkan' => today()->addDay()->toDateString(),
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_LUNAS,
        ]);

        $orderFutureUnpaid = $this->createOrderWithItems($pelanggan, [
            ['produk' => $produk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'nama_penerima' => 'Filter Future Unpaid',
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'tanggal_dibutuhkan' => today()->addDays(4)->toDateString(),
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIBUAT,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
        ]);

        $this->actingAs($admin);

        $perluKonfirmasi = $this->get(route('admin.pesanan.index', ['filter' => 'perlu_konfirmasi']));
        $perluKonfirmasi->assertOk();
        $perluKonfirmasi->assertSee($orderTodayPending->kode_pesanan);
        $perluKonfirmasi->assertDontSee($orderTomorrowScheduledPaid->kode_pesanan);
        $perluKonfirmasi->assertDontSee($orderFutureUnpaid->kode_pesanan);

        $hariIni = $this->get(route('admin.pesanan.index', ['filter' => 'hari_ini']));
        $hariIni->assertOk();
        $hariIni->assertSee($orderTodayPending->kode_pesanan);
        $hariIni->assertDontSee($orderTomorrowScheduledPaid->kode_pesanan);
        $hariIni->assertDontSee($orderFutureUnpaid->kode_pesanan);

        $besok = $this->get(route('admin.pesanan.index', ['filter' => 'besok']));
        $besok->assertOk();
        $besok->assertSee($orderTomorrowScheduledPaid->kode_pesanan);
        $besok->assertDontSee($orderTodayPending->kode_pesanan);
        $besok->assertDontSee($orderFutureUnpaid->kode_pesanan);

        $belumLunas = $this->get(route('admin.pesanan.index', ['filter' => 'belum_lunas']));
        $belumLunas->assertOk();
        $belumLunas->assertSee($orderTodayPending->kode_pesanan);
        $belumLunas->assertSee($orderFutureUnpaid->kode_pesanan);
        $belumLunas->assertDontSee($orderTomorrowScheduledPaid->kode_pesanan);
    }

    public function test_admin_lifecycle_decrements_ready_stock_once_and_marks_lunas_on_selesai(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $readyProduk = $this->createProduk(['nama_produk' => 'Brownies Ready', 'stok' => 10, 'harga' => 80000]);
        $poProduk = $this->createProduk(['nama_produk' => 'Cake Custom PO', 'stok' => 0, 'harga' => 150000]);

        $antarOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 80000, 'jumlah' => 3, 'tipe_item' => Pesanan::TIPE_READY],
            ['produk' => $poProduk, 'harga_satuan' => 150000, 'jumlah' => 2, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'metode_pengambilan' => Pesanan::PENGAMBILAN_ANTAR,
        ]);

        $this->actingAs($admin);

        // 1. menunggu_konfirmasi -> dijadwalkan (decrements ready stok 10 -> 7, leaves PO stok = 0)
        $this->patch(route('admin.pesanan.status', $antarOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
        ])->assertRedirect(route('admin.pesanan.show', $antarOrder->id));

        $antarOrder->refresh();
        $this->assertSame(Pesanan::STATUS_DIJADWALKAN, $antarOrder->status_pesanan);
        $this->assertTrue($antarOrder->stok_dikurangi);
        $this->assertSame(7, $readyProduk->fresh()->stok);
        $this->assertSame(0, $poProduk->fresh()->stok);

        // 2. dijadwalkan -> sedang_dibuat (does NOT double-decrement)
        $this->patch(route('admin.pesanan.status', $antarOrder->id), [
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIBUAT,
        ])->assertRedirect(route('admin.pesanan.show', $antarOrder->id));

        $this->assertSame(7, $readyProduk->fresh()->stok);

        // 3. sedang_dibuat -> sedang_diantar (antar order)
        $this->patch(route('admin.pesanan.status', $antarOrder->id), [
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIANTAR,
        ])->assertRedirect(route('admin.pesanan.show', $antarOrder->id));

        $this->assertSame(7, $readyProduk->fresh()->stok);

        // 4. sedang_diantar -> selesai (marks status_pembayaran = 'lunas', does NOT double-decrement)
        $this->patch(route('admin.pesanan.status', $antarOrder->id), [
            'status_pesanan' => Pesanan::STATUS_SELESAI,
        ])->assertRedirect(route('admin.pesanan.show', $antarOrder->id));

        $antarOrder->refresh();
        $this->assertSame(Pesanan::STATUS_SELESAI, $antarOrder->status_pesanan);
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_LUNAS, $antarOrder->status_pembayaran);
        $this->assertSame(7, $readyProduk->fresh()->stok);

        // Also verify jemput lifecycle: menunggu_konfirmasi -> dijadwalkan -> sedang_dibuat -> siap_dijemput -> selesai
        $jemputOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 80000, 'jumlah' => 2, 'tipe_item' => Pesanan::TIPE_READY],
        ], [
            'metode_pengambilan' => Pesanan::PENGAMBILAN_JEMPUT,
            'alamat_antar' => null,
        ]);

        $this->patch(route('admin.pesanan.status', $jemputOrder->id), ['status_pesanan' => Pesanan::STATUS_DIJADWALKAN]);
        $this->patch(route('admin.pesanan.status', $jemputOrder->id), ['status_pesanan' => Pesanan::STATUS_SEDANG_DIBUAT]);
        $this->patch(route('admin.pesanan.status', $jemputOrder->id), ['status_pesanan' => Pesanan::STATUS_SIAP_DIJEMPUT]);
        $this->patch(route('admin.pesanan.status', $jemputOrder->id), ['status_pesanan' => Pesanan::STATUS_SELESAI]);

        $jemputOrder->refresh();
        $this->assertSame(Pesanan::STATUS_SELESAI, $jemputOrder->status_pesanan);
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_LUNAS, $jemputOrder->status_pembayaran);
        $this->assertSame(5, $readyProduk->fresh()->stok);
    }

    public function test_insufficient_stock_on_confirmation_blocks_transition_and_preserves_stock(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $readyProduk = $this->createProduk(['nama_produk' => 'Nastar Terbatas', 'stok' => 2]);

        $pesanan = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 95000, 'jumlah' => 5, 'tipe_item' => Pesanan::TIPE_READY],
        ]);

        $response = $this->actingAs($admin)->patch(route('admin.pesanan.status', $pesanan->id), [
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
        ]);

        $response->assertRedirect(route('admin.pesanan.show', $pesanan->id));
        $response->assertSessionHas('error');

        $pesanan->refresh();
        $this->assertSame(Pesanan::STATUS_MENUNGGU_KONFIRMASI, $pesanan->status_pesanan);
        $this->assertFalse($pesanan->stok_dikurangi);
        $this->assertSame(2, $readyProduk->fresh()->stok);
    }

    public function test_cancelling_after_and_before_confirmation_handles_stock_and_alasan_batal_correctly(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $readyProduk = $this->createProduk(['nama_produk' => 'Kastengel Ready', 'stok' => 10]);
        $poProduk = $this->createProduk(['nama_produk' => 'Spikoe PO', 'stok' => 0]);

        // Case A: Cancel AFTER confirmation -> restores ready stock & saves alasan_batal
        $confirmedOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 100000, 'jumlah' => 4, 'tipe_item' => Pesanan::TIPE_READY],
            ['produk' => $poProduk, 'harga_satuan' => 140000, 'jumlah' => 2, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
        ]);

        $this->actingAs($admin);

        $this->patch(route('admin.pesanan.status', $confirmedOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
        ])->assertRedirect(route('admin.pesanan.show', $confirmedOrder->id));

        $this->assertSame(6, $readyProduk->fresh()->stok);
        $this->assertSame(0, $poProduk->fresh()->stok);

        $this->patch(route('admin.pesanan.status', $confirmedOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIBATALKAN,
            'alasan_batal' => 'Pembeli membatalkan lewat WA',
        ])->assertRedirect(route('admin.pesanan.show', $confirmedOrder->id));

        $confirmedOrder->refresh();
        $this->assertSame(Pesanan::STATUS_DIBATALKAN, $confirmedOrder->status_pesanan);
        $this->assertFalse($confirmedOrder->stok_dikurangi);
        $this->assertSame('Pembeli membatalkan lewat WA', $confirmedOrder->alasan_batal);
        $this->assertSame(10, $readyProduk->fresh()->stok);
        $this->assertSame(0, $poProduk->fresh()->stok);

        // Case B: Cancel BEFORE confirmation -> does NOT inflate stock
        $unconfirmedOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $readyProduk, 'harga_satuan' => 100000, 'jumlah' => 3, 'tipe_item' => Pesanan::TIPE_READY],
        ]);

        $this->patch(route('admin.pesanan.status', $unconfirmedOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIBATALKAN,
            'alasan_batal' => 'Slot penuh',
        ])->assertRedirect(route('admin.pesanan.show', $unconfirmedOrder->id));

        $unconfirmedOrder->refresh();
        $this->assertSame(Pesanan::STATUS_DIBATALKAN, $unconfirmedOrder->status_pesanan);
        $this->assertFalse($unconfirmedOrder->stok_dikurangi);
        $this->assertSame('Slot penuh', $unconfirmedOrder->alasan_batal);
        $this->assertSame(10, $readyProduk->fresh()->stok);
    }

    public function test_delivery_pickup_status_mismatch_is_rejected(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $poProduk = $this->createProduk(['stok' => 0]);

        $antarOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $poProduk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'metode_pengambilan' => Pesanan::PENGAMBILAN_ANTAR,
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIBUAT,
        ]);

        $jemputOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $poProduk, 'harga_satuan' => 75000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'metode_pengambilan' => Pesanan::PENGAMBILAN_JEMPUT,
            'alamat_antar' => null,
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIBUAT,
        ]);

        $this->actingAs($admin);

        // antar order rejects siap_dijemput
        $this->patch(route('admin.pesanan.status', $antarOrder->id), [
            'status_pesanan' => Pesanan::STATUS_SIAP_DIJEMPUT,
        ])->assertRedirect(route('admin.pesanan.show', $antarOrder->id))
            ->assertSessionHas('error');

        $this->assertSame(Pesanan::STATUS_SEDANG_DIBUAT, $antarOrder->fresh()->status_pesanan);

        // jemput order rejects sedang_diantar
        $this->patch(route('admin.pesanan.status', $jemputOrder->id), [
            'status_pesanan' => Pesanan::STATUS_SEDANG_DIANTAR,
        ])->assertRedirect(route('admin.pesanan.show', $jemputOrder->id))
            ->assertSessionHas('error');

        $this->assertSame(Pesanan::STATUS_SEDANG_DIBUAT, $jemputOrder->fresh()->status_pesanan);
    }

    public function test_admin_can_update_po_tanggal_dibutuhkan_and_terminal_states_reject_updates(): void
    {
        $admin = $this->createAdmin();
        $pelanggan = $this->createPelanggan();
        $poProduk = $this->createProduk(['stok' => 0]);

        $poOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $poProduk, 'harga_satuan' => 120000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'tanggal_dibutuhkan' => today()->addDays(2)->toDateString(),
            'waktu_dibutuhkan' => 'Pagi (08.00 - 11.00)',
        ]);

        $newDate = today()->addDays(5)->toDateString();

        $this->actingAs($admin);

        $this->patch(route('admin.pesanan.tanggal', $poOrder->id), [
            'tanggal_dibutuhkan' => $newDate,
            'waktu_dibutuhkan' => 'Sore (15.00 - 18.00)',
        ])->assertRedirect(route('admin.pesanan.show', $poOrder->id))
            ->assertSessionHas('success');

        $poOrder->refresh();
        $this->assertSame($newDate, $poOrder->tanggal_dibutuhkan->toDateString());
        $this->assertSame('Sore (15.00 - 18.00)', $poOrder->waktu_dibutuhkan);

        // Terminal state: selesai rejects status change, tanggal update, and reverting payment to belum_lunas
        $selesaiOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $poProduk, 'harga_satuan' => 120000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'status_pesanan' => Pesanan::STATUS_SELESAI,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_LUNAS,
        ]);

        $this->patch(route('admin.pesanan.status', $selesaiOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIBATALKAN,
        ])->assertSessionHas('error');
        $this->assertSame(Pesanan::STATUS_SELESAI, $selesaiOrder->fresh()->status_pesanan);

        $this->patch(route('admin.pesanan.tanggal', $selesaiOrder->id), [
            'tanggal_dibutuhkan' => today()->addDays(6)->toDateString(),
        ])->assertSessionHas('error');

        $this->patch(route('admin.pesanan.pembayaran', $selesaiOrder->id), [
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
        ])->assertSessionHas('error');
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_LUNAS, $selesaiOrder->fresh()->status_pembayaran);

        // Terminal state: dibatalkan rejects status change, tanggal update, and payment update to lunas
        $batalOrder = $this->createOrderWithItems($pelanggan, [
            ['produk' => $poProduk, 'harga_satuan' => 120000, 'jumlah' => 1, 'tipe_item' => Pesanan::TIPE_PO],
        ], [
            'tipe_pesanan' => Pesanan::TIPE_PO,
            'status_pesanan' => Pesanan::STATUS_DIBATALKAN,
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS,
            'alasan_batal' => 'Dibatalkan pembeli',
        ]);

        $this->patch(route('admin.pesanan.status', $batalOrder->id), [
            'status_pesanan' => Pesanan::STATUS_DIJADWALKAN,
        ])->assertSessionHas('error');
        $this->assertSame(Pesanan::STATUS_DIBATALKAN, $batalOrder->fresh()->status_pesanan);

        $this->patch(route('admin.pesanan.tanggal', $batalOrder->id), [
            'tanggal_dibutuhkan' => today()->addDays(6)->toDateString(),
        ])->assertSessionHas('error');

        $this->patch(route('admin.pesanan.pembayaran', $batalOrder->id), [
            'status_pembayaran' => Pesanan::STATUS_PEMBAYARAN_LUNAS,
        ])->assertSessionHas('error');
        $this->assertSame(Pesanan::STATUS_PEMBAYARAN_BELUM_LUNAS, $batalOrder->fresh()->status_pembayaran);
    }
}
