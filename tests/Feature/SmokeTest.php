<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_diarahkan_ke_halaman_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_admin_dapat_login_dan_membuka_dashboard(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        $this->actingAs($admin)->get('/dashboard')
            ->assertOk()
            ->assertSee('Total Barang')
            ->assertSee('Transaksi Terbaru');
    }

    public function test_semua_halaman_utama_dapat_dibuka(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        foreach (['/dashboard', '/items', '/categories', '/suppliers', '/transactions', '/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_staff_tidak_dapat_membuka_manajemen_pengguna(): void
    {
        $staff = User::where('email', 'staff@inventaris.test')->firstOrFail();

        $this->actingAs($staff)->get('/users')->assertForbidden();
    }

    public function test_halaman_form_dan_detail_dapat_dibuka(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $item = Item::firstOrFail();
        $category = Category::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $transaction = StockTransaction::firstOrFail();

        $urls = [
            '/categories/create',
            '/categories/'.$category->id.'/edit',
            '/suppliers/create',
            '/suppliers/'.$supplier->id.'/edit',
            '/items/create',
            '/items/'.$item->id,
            '/items/'.$item->id.'/edit',
            '/transactions/create',
            '/transactions/'.$transaction->id.'/edit',
            '/users/create',
            '/users/'.$admin->id.'/edit',
        ];

        foreach ($urls as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_transaksi_mengubah_stok_dan_hapus_mengembalikannya(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $item = Item::firstOrFail();
        $stockAwal = $item->stock;

        $this->actingAs($admin)->post('/transactions', [
            'item_id' => $item->id,
            'type' => 'masuk',
            'quantity' => 5,
            'transaction_date' => now()->toDateString(),
            'note' => 'Uji stok',
        ])->assertRedirect('/transactions');

        $this->assertSame($stockAwal + 5, $item->fresh()->stock);

        $transaction = StockTransaction::latest('id')->firstOrFail();

        $this->actingAs($admin)->delete('/transactions/'.$transaction->id)
            ->assertRedirect('/transactions');

        $this->assertSame($stockAwal, $item->fresh()->stock);
    }

    public function test_stok_tidak_boleh_minus(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $item = Item::firstOrFail();
        $jumlahTransaksi = StockTransaction::count();

        $this->actingAs($admin)->post('/transactions', [
            'item_id' => $item->id,
            'type' => 'keluar',
            'quantity' => $item->stock + 100,
            'transaction_date' => now()->toDateString(),
        ])->assertSessionHasErrors('quantity');

        $this->assertSame($jumlahTransaksi, StockTransaction::count());
    }

    public function test_crud_kategori_berjalan(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();

        $this->actingAs($admin)->post('/categories', [
            'name' => 'Kategori Uji',
            'description' => 'Deskripsi uji',
        ])->assertRedirect('/categories');

        $category = Category::where('name', 'Kategori Uji')->firstOrFail();

        $this->actingAs($admin)->put('/categories/'.$category->id, [
            'name' => 'Kategori Uji Diperbarui',
            'description' => 'Deskripsi baru',
        ])->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Kategori Uji Diperbarui']);

        $this->actingAs($admin)->delete('/categories/'.$category->id)->assertRedirect('/categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_validasi_kode_barang_unik(): void
    {
        $admin = User::where('email', 'admin@inventaris.test')->firstOrFail();
        $item = Item::firstOrFail();

        $this->actingAs($admin)->post('/items', [
            'code' => $item->code,
            'name' => 'Barang Duplikat',
            'category_id' => $item->category_id,
            'supplier_id' => $item->supplier_id,
            'unit' => 'pcs',
            'stock' => 1,
            'min_stock' => 1,
            'price' => 1000,
        ])->assertSessionHasErrors('code');
    }
}
