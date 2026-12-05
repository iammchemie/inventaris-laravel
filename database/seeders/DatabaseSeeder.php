<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\StockTransaction;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@inventaris.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $staff = User::create([
            'name' => 'Petugas Gudang',
            'email' => 'staff@inventaris.test',
            'password' => Hash::make('password'),
            'role' => 'staff',
        ]);

        $categories = collect([
            'Elektronik' => 'Perangkat komputer dan aksesorisnya.',
            'Alat Tulis' => 'Kebutuhan administrasi dan perkantoran.',
            'Perlengkapan Kebersihan' => 'Peralatan dan cairan pembersih.',
            'Makanan & Minuman' => 'Persediaan konsumsi harian.',
        ])->map(fn ($description, $name) => Category::create([
            'name' => $name,
            'description' => $description,
        ]));

        $suppliers = collect([
            'PT Sumber Makmur' => ['phone' => '021-5550101', 'email' => 'sales@sumbermakmur.test', 'address' => 'Jl. Industri No. 12, Jakarta'],
            'CV Jaya Abadi' => ['phone' => '022-5550202', 'email' => 'order@jayaabadi.test', 'address' => 'Jl. Merdeka No. 8, Bandung'],
            'Toko Sinar Elektronik' => ['phone' => '031-5550303', 'email' => 'info@sinarelektronik.test', 'address' => 'Jl. Pahlawan No. 45, Surabaya'],
        ])->map(fn ($data, $name) => Supplier::create(['name' => $name] + $data));

        $itemData = [
            ['ELK-001', 'Laptop Lenovo ThinkPad', 'Elektronik', 'Toko Sinar Elektronik', 'unit', 3, 8500000, 10, 4],
            ['ELK-002', 'Mouse Wireless Logitech', 'Elektronik', 'Toko Sinar Elektronik', 'unit', 10, 185000, 40, 35],
            ['ELK-003', 'Keyboard Mechanical', 'Elektronik', 'Toko Sinar Elektronik', 'unit', 5, 450000, 25, 5],
            ['ATK-001', 'Kertas HVS A4 80gsm', 'Alat Tulis', 'PT Sumber Makmur', 'rim', 20, 55000, 100, 85],
            ['ATK-002', 'Pulpen Gel Hitam', 'Alat Tulis', 'PT Sumber Makmur', 'pcs', 50, 3500, 200, 190],
            ['ATK-003', 'Map Plastik', 'Alat Tulis', 'PT Sumber Makmur', 'pcs', 30, 2500, 80, 20],
            ['KBR-001', 'Sapu Ijuk', 'Perlengkapan Kebersihan', 'CV Jaya Abadi', 'unit', 5, 25000, 20, 8],
            ['KBR-002', 'Pembersih Lantai 1L', 'Perlengkapan Kebersihan', 'CV Jaya Abadi', 'botol', 10, 18000, 40, 38],
            ['KBR-003', 'Tempat Sampah 20L', 'Perlengkapan Kebersihan', 'CV Jaya Abadi', 'unit', 5, 75000, 15, 15],
            ['MKN-001', 'Air Mineral Galon', 'Makanan & Minuman', 'PT Sumber Makmur', 'galon', 10, 20000, 50, 45],
            ['MKN-002', 'Kopi Sachet', 'Makanan & Minuman', 'PT Sumber Makmur', 'kotak', 15, 45000, 60, 55],
            ['MKN-003', 'Gula Pasir 1kg', 'Makanan & Minuman', 'PT Sumber Makmur', 'kg', 10, 17000, 30, 12],
        ];

        foreach ($itemData as $index => [$code, $name, $category, $supplier, $unit, $minStock, $price, $initial, $sold]) {
            $item = Item::create([
                'code' => $code,
                'name' => $name,
                'category_id' => $categories[$category]->id,
                'supplier_id' => $suppliers[$supplier]->id,
                'unit' => $unit,
                'stock' => 0,
                'min_stock' => $minStock,
                'price' => $price,
            ]);

            $user = $index % 2 === 0 ? $admin : $staff;

            StockTransaction::create([
                'item_id' => $item->id,
                'user_id' => $user->id,
                'type' => 'masuk',
                'quantity' => $initial,
                'transaction_date' => now()->subDays(30)->toDateString(),
                'note' => 'Penerimaan stok awal',
            ]);

            if ($sold > 0) {
                StockTransaction::create([
                    'item_id' => $item->id,
                    'user_id' => $user->id,
                    'type' => 'keluar',
                    'quantity' => $sold,
                    'transaction_date' => now()->subDays(5)->toDateString(),
                    'note' => 'Pengambilan kebutuhan operasional',
                ]);
            }

            $item->update(['stock' => $initial - $sold]);
        }
    }
}
