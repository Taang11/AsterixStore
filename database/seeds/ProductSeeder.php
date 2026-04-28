<?php

use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'name' => 'Sony Alpha a7 IV Mirrorless Camera',
                'description' => 'Kamera mirrorless full-frame terbaru dari Sony dengan resolusi 33MP dan kemampuan rekam 4K 60p.',
                'price' => 35000000,
                'stock' => 10,
                'categories_id' => 1,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Apple MacBook Pro M2 14-inch',
                'description' => 'Laptop super cepat dengan chip M2 Pro, RAM 16GB, SSD 512GB dan layar Liquid Retina XDR.',
                'price' => 32500000,
                'stock' => 5,
                'categories_id' => 1,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Mechanical Keyboard Keychron Q1',
                'description' => 'Custom mechanical keyboard dengan material full aluminium, gasket mount, dan hot-swappable.',
                'price' => 2800000,
                'stock' => 20,
                'categories_id' => 1,
                'image' => 'https://images.unsplash.com/photo-1595225476474-87563907a212?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Kemeja Flannel Pria Premium',
                'description' => 'Kemeja flannel lengan panjang dengan material katun tebal namun lembut, cocok untuk gaya kasual.',
                'price' => 350000,
                'stock' => 50,
                'categories_id' => 2,
                'image' => 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Jaket Denim Vintage',
                'description' => 'Jaket denim dengan potongan klasik dan bahan yang nyaman dipakai seharian.',
                'price' => 450000,
                'stock' => 15,
                'categories_id' => 2,
                'image' => 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Jam Tangan Minimalis Kulit',
                'description' => 'Jam tangan dengan desain elegan, dial putih bersih, dan tali kulit asli berwarna cokelat.',
                'price' => 1250000,
                'stock' => 30,
                'categories_id' => 3,
                'image' => 'https://images.unsplash.com/photo-1524805444758-089113d48a6d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Kacamata Hitam Klasik Retro',
                'description' => 'Kacamata anti-UV dengan frame hitam klasik yang cocok untuk berbagai bentuk wajah.',
                'price' => 850000,
                'stock' => 25,
                'categories_id' => 3,
                'image' => 'https://images.unsplash.com/photo-1511499767150-a48a237f0083?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ],
            [
                'name' => 'Kursi Kerja Ergonomis Jaring',
                'description' => 'Kursi kantor dengan dukungan tulang punggung (lumbar support) dan sandaran kepala yang dapat disesuaikan.',
                'price' => 2200000,
                'stock' => 8,
                'categories_id' => 4,
                'image' => 'https://images.unsplash.com/photo-1505843490538-5133c6c7d0e1?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
            ]
        ];

        foreach ($products as $product) {
            \App\Product::firstOrCreate(
                ['name' => $product['name']],
                $product
            );
        }
    }
}
