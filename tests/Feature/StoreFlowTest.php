<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class StoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_customer_can_add_a_book_to_the_cart_and_check_out(): void
    {
        $user = User::factory()->create();
        $buku = $this->createBook(stok: 5, harga: 50000);

        $this->actingAs($user)
            ->post(route('cart.add', $buku))
            ->assertRedirect();

        $this->assertSame([$buku->id => 1], session('cart'));

        $this->actingAs($user)
            ->withSession(['cart' => [$buku->id => 2]])
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Pesanan');

        $response = $this->actingAs($user)
            ->withSession(['cart' => [$buku->id => 2]])
            ->post(route('checkout.store'), ['metode' => 'qris']);

        $pesanan = Pesanan::query()->firstOrFail();

        $response->assertRedirect(route('payments.show', $pesanan));
        $this->assertSame(3, $buku->fresh()->stok);
        $this->assertSame('pending', $pesanan->status);
        $this->assertSame('menunggu', $pesanan->pembayaran->status);

        $this->actingAs($user)
            ->get(route('payments.show', $pesanan))
            ->assertOk()
            ->assertSee('Instruksi Bayar QRIS');

        $this->actingAs($user)
            ->post(route('payments.confirm', $pesanan))
            ->assertRedirect(route('payments.show', $pesanan));

        $this->assertSame('lunas', $pesanan->pembayaran->fresh()->status);
        $this->assertSame('dibayar', $pesanan->fresh()->status);
    }

    public function test_checkout_rolls_back_when_stock_is_not_enough(): void
    {
        $user = User::factory()->create();
        $buku = $this->createBook(stok: 1);

        $this->actingAs($user)
            ->withSession(['cart' => [$buku->id => 5]])
            ->post(route('checkout.store'), ['metode' => 'transfer'])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('pesanan', 0);
        $this->assertSame(1, $buku->fresh()->stok);
    }

    public function test_another_customer_cannot_view_someone_elses_payment(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $buku = $this->createBook();

        $this->actingAs($owner)
            ->withSession(['cart' => [$buku->id => 1]])
            ->post(route('checkout.store'), ['metode' => 'qris']);

        $pesanan = Pesanan::query()->firstOrFail();

        $this->actingAs($other)
            ->get(route('payments.show', $pesanan))
            ->assertForbidden();
    }

    public function test_an_admin_can_create_a_category_and_a_book(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'nama' => 'Novel Remaja',
                'deskripsi' => 'Bacaan remaja.',
            ])
            ->assertRedirect(route('admin.categories.index'));

        $kategori = Kategori::query()->where('nama', 'Novel Remaja')->firstOrFail();
        $this->assertSame('novel-remaja', $kategori->slug);

        $this->actingAs($admin)
            ->post(route('admin.books.store'), [
                'kategori_id' => $kategori->id,
                'judul' => 'Buku Uji',
                'penulis' => 'Penulis Uji',
                'penerbit' => 'Penerbit Uji',
                'harga' => 75000,
                'stok' => 7,
                'deskripsi' => 'Deskripsi uji.',
                'cover' => 'https://example.com/cover.jpg',
            ])
            ->assertRedirect(route('admin.books.index'));

        $this->assertDatabaseHas('buku', [
            'judul' => 'Buku Uji',
            'kategori_id' => $kategori->id,
        ]);
    }

    public function test_a_customer_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'pelanggan@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'pelanggan@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('catalog'));

        $this->assertAuthenticatedAs($user);
    }

    private function createBook(int $stok = 10, int $harga = 90000): Buku
    {
        return Buku::query()->create([
            'judul' => 'Buku Contoh',
            'penulis' => 'Penulis Contoh',
            'penerbit' => 'Penerbit Contoh',
            'harga' => $harga,
            'stok' => $stok,
            'deskripsi' => 'Deskripsi buku contoh.',
        ]);
    }
}
