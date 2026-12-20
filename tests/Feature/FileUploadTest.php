<?php

namespace Tests\Feature;

use App\Models\Produk;
use App\Models\ProdukImage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_and_replace_profile_picture(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Admin Test',
            'role' => 'Admin',
        ]);

        // Upload foto pertama
        $firstPhoto = UploadedFile::fake()->image('avatar-1.jpg', 300, 300);

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name'            => 'Admin Updated',
            'profile_picture' => $firstPhoto,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $user->refresh();
        $firstPath = $user->profile_picture;

        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('profile-pictures/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Upload foto kedua -> foto lama harus terhapus dari storage
        $secondPhoto = UploadedFile::fake()->image('avatar-2.png', 300, 300);

        $this->actingAs($user)->patch(route('profile.update'), [
            'name'            => 'Admin Updated',
            'profile_picture' => $secondPhoto,
        ])->assertRedirect();

        $user->refresh();
        $this->assertNotEquals($firstPath, $user->profile_picture);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($user->profile_picture);
    }

    public function test_profile_picture_rejects_non_image_file(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['role' => 'Pelanggan']);
        $fakePdf = UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)->patch(route('profile.update'), [
            'name'            => $user->name,
            'profile_picture' => $fakePdf,
        ]);

        $response->assertSessionHasErrors('profile_picture');
    }

    public function test_admin_can_upload_multiple_images_for_product_and_guest_can_view_them(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'Admin']);

        $files = [
            UploadedFile::fake()->image('kue-1.jpg', 600, 400),
            UploadedFile::fake()->image('kue-2.png', 600, 400),
            UploadedFile::fake()->image('kue-3.jpg', 600, 400),
        ];

        $response = $this->actingAs($admin)->post(route('produk.store'), [
            'kode_produk' => 'PRD-TEST-01',
            'nama_produk' => 'Brownies Fudgy Spesial',
            'kategori'    => 'Kue Basah',
            'harga'       => 65000,
            'stok'        => 20,
            'satuan'      => 'Box',
            'deskripsi'   => 'Brownies cokelat fudgy premium dengan 3 varian topping.',
            'images'      => $files,
        ]);

        $response->assertRedirect(route('produk.index'));

        $produk = Produk::with('images')->where('kode_produk', 'PRD-TEST-01')->first();
        $this->assertNotNull($produk);
        $this->assertCount(3, $produk->images);

        foreach ($produk->images as $img) {
            $this->assertStringStartsWith('produk-images/', $img->image_path);
            Storage::disk('public')->assertExists($img->image_path);
        }

        // Cek halaman guest beranda menampilkan produk dan path gambarnya
        $guestResponse = $this->get(route('beranda'));
        $guestResponse->assertStatus(200);
        $guestResponse->assertSee('Brownies Fudgy Spesial');
        $guestResponse->assertSee('3 Foto');
        $guestResponse->assertSee('storage/' . $produk->images->first()->image_path);
    }

    public function test_admin_can_add_and_delete_product_images_on_update_and_destroy(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'Admin']);

        $this->actingAs($admin)->post(route('produk.store'), [
            'kode_produk' => 'PRD-TEST-02',
            'nama_produk' => 'Bolu Gulung Pandan',
            'kategori'    => 'Bolu & Roll Cake',
            'harga'       => 50000,
            'stok'        => 15,
            'satuan'      => 'Box',
            'images'      => [
                UploadedFile::fake()->image('bolu-1.jpg', 500, 400),
                UploadedFile::fake()->image('bolu-2.jpg', 500, 400),
            ],
        ]);

        $produk = Produk::with('images')->where('kode_produk', 'PRD-TEST-02')->firstOrFail();
        $imgToDelete = $produk->images->first();
        $deletedPath = $imgToDelete->image_path;

        // Update: hapus 1 foto lama, tambah 2 foto baru
        $this->actingAs($admin)->put(route('produk.update', $produk->produk_id), [
            'kode_produk'   => 'PRD-TEST-02',
            'nama_produk'   => 'Bolu Gulung Pandan Keju',
            'kategori'      => 'Bolu & Roll Cake',
            'harga'         => 55000,
            'stok'          => 18,
            'satuan'        => 'Box',
            'delete_images' => [$imgToDelete->id],
            'images'        => [
                UploadedFile::fake()->image('bolu-3.jpg', 500, 400),
                UploadedFile::fake()->image('bolu-4.jpg', 500, 400),
            ],
        ])->assertRedirect(route('produk.index'));

        Storage::disk('public')->assertMissing($deletedPath);
        $produk->refresh();
        $produk->load('images');
        $this->assertCount(3, $produk->images);

        $remainingPaths = $produk->images->pluck('image_path')->all();

        // Destroy produk -> seluruh file gambar ikut terhapus dari storage & DB
        $this->actingAs($admin)->delete(route('produk.destroy', $produk->produk_id))
            ->assertRedirect(route('produk.index'));

        foreach ($remainingPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        $this->assertEquals(0, ProdukImage::where('produk_id', $produk->produk_id)->count());
    }
}
