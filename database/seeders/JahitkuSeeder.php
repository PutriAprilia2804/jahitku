<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JahitkuSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        $products = [
            [
                'slug' => 'dress-a-line',
                'name' => 'Dress A -Line',
                'category' => 'wanita',
                'price' => 250000,
                'original_price' => 320000,
                'discount' => '22%',
                'rating' => 4.8,
                'reviews_count' => 120,
                'description' => 'Dress A-Line dengan bahan premium, nyaman digunakan untuk berbagai acara.',
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#E88A8A', '#F2AD85', '#172554', '#111111', '#9CA3AF']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'kemeja-linen',
                'name' => 'Kemeja Linen',
                'category' => 'pria',
                'price' => 250000,
                'original_price' => 300000,
                'discount' => '17%',
                'rating' => 4.9,
                'reviews_count' => 85,
                'description' => 'Kemeja linen adem dan jatuh rapi, cocok untuk acara santai hingga semi-formal.',
                'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#1E3A8A', '#F5F5F4', '#1F2937', '#78350F']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'dress-polkadot',
                'name' => 'Dress Polkadot',
                'category' => 'wanita',
                'price' => 100000,
                'original_price' => 135000,
                'discount' => '26%',
                'rating' => 4.8,
                'reviews_count' => 58,
                'description' => 'Dress motif polkadot manis dengan potongan ringan dan nyaman dipakai.',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#F5F5F4', '#111111', '#E88A8A']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'outer-linen',
                'name' => 'Outer Linen',
                'category' => 'wanita',
                'price' => 150000,
                'original_price' => 190000,
                'discount' => '21%',
                'rating' => 4.7,
                'reviews_count' => 64,
                'description' => 'Outer linen ringan yang mudah dipadukan dengan inner polos maupun dress.',
                'image' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#111827', '#E5E7EB', '#D6D3D1', '#7F1D1D']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'is_featured' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'rok-plisket',
                'name' => 'Rok Plisket',
                'category' => 'wanita',
                'price' => 100000,
                'original_price' => 130000,
                'discount' => '23%',
                'rating' => 4.8,
                'reviews_count' => 92,
                'description' => 'Rok plisket dengan lipatan rapi dan karet pinggang fleksibel.',
                'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#111111', '#D6B39A', '#4B5563', '#6B1D2F']),
                'sizes' => json_encode(['S', 'M', 'L', 'XL']),
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'brokat',
                'name' => 'Brokat',
                'category' => 'bahan',
                'price' => 70000,
                'original_price' => 90000,
                'discount' => '22%',
                'rating' => 4.9,
                'reviews_count' => 51,
                'description' => 'Kain brokat motif elegan per meter untuk kebaya maupun busana custom.',
                'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#E9D5FF', '#FDE68A', '#CBD5E1', '#FBCFE8']),
                'sizes' => json_encode(['1m', '2m', '3m', 'Custom']),
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'linen',
                'name' => 'Linen',
                'category' => 'bahan',
                'price' => 60000,
                'original_price' => 75000,
                'discount' => '20%',
                'rating' => 4.8,
                'reviews_count' => 73,
                'description' => 'Kain linen berserat alami yang sejuk dan tidak menerawang.',
                'image' => 'https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=800&q=80',
                'colors' => json_encode(['#FBCFE8', '#FEF3C7', '#E5E7EB', '#5E1418']),
                'sizes' => json_encode(['1m', '2m', '3m', 'Custom']),
                'is_featured' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($products as $prod) {
            DB::table('products')->updateOrInsert(['slug' => $prod['slug']], $prod);
        }

        if ($user) {
            $orderId = DB::table('orders')->updateOrInsert(
                ['code' => 'JK20260915'],
                [
                    'user_id' => $user->id,
                    'status_group' => 'dikirim',
                    'status_text' => 'Dalam Perjalanan',
                    'step' => 3,
                    'payment_method' => 'Transfer Bank',
                    'payment_channel' => 'BCA',
                    'subtotal' => 625000,
                    'discount_amount' => 0,
                    'total_amount' => 625000,
                    'ordered_at' => now()->subDays(2),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $orderRow = DB::table('orders')->where('code', 'JK20260915')->first();
            if ($orderRow && DB::table('order_items')->where('order_id', $orderRow->id)->doesntExist()) {
                DB::table('order_items')->insert([
                    [
                        'order_id' => $orderRow->id,
                        'item_type' => 'product',
                        'item_name' => 'Dress A - Line',
                        'variant_color' => 'Dusty Pink',
                        'variant_size' => 'M',
                        'unit_price' => 250000,
                        'qty' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'order_id' => $orderRow->id,
                        'item_type' => 'product',
                        'item_name' => 'Outer Linen',
                        'variant_color' => 'Black',
                        'variant_size' => 'L',
                        'unit_price' => 150000,
                        'qty' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'order_id' => $orderRow->id,
                        'item_type' => 'product',
                        'item_name' => 'Kemeja Basic',
                        'variant_color' => 'White',
                        'variant_size' => 'M',
                        'unit_price' => 225000,
                        'qty' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }
    }
}