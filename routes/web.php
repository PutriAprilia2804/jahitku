<?php

use App\Http\Controllers\ProfileController;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

if (!function_exists('jahitkuProducts')) {
    function jahitkuProducts(): array
    {
        if (Schema::hasTable('products')) {
            $rows = DB::table('products')->orderBy('id')->get();

            if ($rows->isNotEmpty()) {
                $items = [];
                foreach ($rows as $row) {
                    $colors = is_string($row->colors) ? json_decode($row->colors, true) : ($row->colors ?? []);
                    $sizes = is_string($row->sizes) ? json_decode($row->sizes, true) : ($row->sizes ?? []);

                    $items[$row->slug] = [
                        'id' => (int) $row->id,
                        'slug' => $row->slug,
                        'name' => $row->name,
                        'category' => $row->category,
                        'price' => (int) $row->price,
                        'original_price' => (int) ($row->original_price ?? $row->price),
                        'discount' => $row->discount ?? '0%',
                        'rating' => (string) ($row->rating ?? '4.8'),
                        'reviews' => ($row->reviews_count ?? 0) . ' ulasan',
                        'description' => $row->description ?? '',
                        'image' => $row->image ?? 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                        'colors' => is_array($colors) && !empty($colors) ? $colors : ['#111111'],
                        'sizes' => is_array($sizes) && !empty($sizes) ? $sizes : ['S', 'M', 'L', 'XL'],
                    ];
                }

                return $items;
            }
        }

        return [
            'dress-a-line' => [
                'id' => 1,
                'slug' => 'dress-a-line',
                'name' => 'Dress A -Line',
                'category' => 'wanita',
                'price' => 250000,
                'original_price' => 320000,
                'discount' => '22%',
                'rating' => '4.8',
                'reviews' => '120 ulasan',
                'description' => 'Dress A-Line dengan bahan premium, nyaman digunakan untuk berbagai acara. Tersedia dalam berbagai pilihan warna dan ukuran.',
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#E88A8A', '#F2AD85', '#172554', '#111111', '#9CA3AF'],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            'kemeja-linen' => [
                'id' => 2,
                'slug' => 'kemeja-linen',
                'name' => 'Kemeja Linen',
                'category' => 'pria',
                'price' => 250000,
                'original_price' => 300000,
                'discount' => '17%',
                'rating' => '4.9',
                'reviews' => '85 ulasan',
                'description' => 'Kemeja linen adem dan jatuh rapi, cocok untuk acara santai hingga semi-formal dengan jahitan presisi.',
                'image' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#1E3A8A', '#F5F5F4', '#1F2937', '#78350F'],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            'dress-polkadot' => [
                'id' => 3,
                'slug' => 'dress-polkadot',
                'name' => 'Dress Polkadot',
                'category' => 'wanita',
                'price' => 100000,
                'original_price' => 135000,
                'discount' => '26%',
                'rating' => '4.8',
                'reviews' => '58 ulasan',
                'description' => 'Dress motif polkadot manis dengan potongan ringan dan nyaman dipakai untuk aktivitas harian maupun santai.',
                'image' => 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#F5F5F4', '#111111', '#E88A8A'],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            'outer-linen' => [
                'id' => 4,
                'slug' => 'outer-linen',
                'name' => 'Outer Linen',
                'category' => 'wanita',
                'price' => 150000,
                'original_price' => 190000,
                'discount' => '21%',
                'rating' => '4.7',
                'reviews' => '64 ulasan',
                'description' => 'Outer linen ringan yang mudah dipadukan dengan inner polos maupun dress untuk tampilan sehari-hari.',
                'image' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#111827', '#E5E7EB', '#D6D3D1', '#7F1D1D'],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            'rok-plisket' => [
                'id' => 5,
                'slug' => 'rok-plisket',
                'name' => 'Rok Plisket',
                'category' => 'wanita',
                'price' => 100000,
                'original_price' => 130000,
                'discount' => '23%',
                'rating' => '4.8',
                'reviews' => '92 ulasan',
                'description' => 'Rok plisket dengan lipatan rapi dan karet pinggang fleksibel, nyaman dipakai seharian.',
                'image' => 'https://images.unsplash.com/photo-1583496661160-fb5886a0aaaa?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#111111', '#D6B39A', '#4B5563', '#6B1D2F'],
                'sizes' => ['S', 'M', 'L', 'XL'],
            ],
            'brokat' => [
                'slug' => 'brokat',
                'id' => 6,
                'name' => 'Brokat',
                'category' => 'bahan',
                'price' => 70000,
                'original_price' => 90000,
                'discount' => '22%',
                'rating' => '4.9',
                'reviews' => '51 ulasan',
                'description' => 'Kain brokat motif elegan per meter untuk kebaya, dress pesta, maupun custom busana spesial.',
                'image' => 'https://images.unsplash.com/photo-1620799140408-edc6dcb6d633?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#E9D5FF', '#FDE68A', '#CBD5E1', '#FBCFE8'],
                'sizes' => ['1m', '2m', '3m', 'Custom'],
            ],
            'linen' => [
                'id' => 7,
                'slug' => 'linen',
                'name' => 'Linen',
                'category' => 'bahan',
                'price' => 60000,
                'original_price' => 75000,
                'discount' => '20%',
                'rating' => '4.8',
                'reviews' => '73 ulasan',
                'description' => 'Kain linen berserat alami yang sejuk dan tidak menerawang, ideal untuk kemeja, tunik, dan celana.',
                'image' => 'https://images.unsplash.com/photo-1528459801416-a9e53bbf4e17?auto=format&fit=crop&w=800&q=80',
                'colors' => ['#FBCFE8', '#FEF3C7', '#E5E7EB', '#5E1418'],
                'sizes' => ['1m', '2m', '3m', 'Custom'],
            ],
        ];
    }
}

if (!function_exists('jahitkuActiveProfile')) {
    function jahitkuActiveProfile(): array
    {
        $user = Auth::user();

        return [
            'name' => $user->name ?? 'Putri Aprilia',
            'email' => $user->email ?? 'Putriaprilia@gmail.com',
            'phone' => $user->phone ?? '081234567890',
            'address' => $user->address ?? 'Jl. Talun Kenas, Kecamatan STM Hilir, Kabupaten Deli Serdang',
        ];
    }
}

if (!function_exists('jahitkuGetWishlist')) {
    function jahitkuGetWishlist(int $userId): array
    {
        if (!Schema::hasTable('wishlists') || !Schema::hasTable('products')) {
            return [];
        }

        $rows = DB::table('wishlists')
            ->join('products', 'wishlists.product_id', '=', 'products.id')
            ->where('wishlists.user_id', $userId)
            ->select('products.id', 'products.slug', 'products.name', 'products.price', 'products.image')
            ->orderByDesc('wishlists.created_at')
            ->get();

        $wishlist = [];
        foreach ($rows as $row) {
            $wishlist[$row->slug] = [
                'id' => (int) $row->id,
                'slug' => $row->slug,
                'name' => $row->name,
                'price' => (int) $row->price,
                'image' => $row->image ?? 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
            ];
        }

        return $wishlist;
    }
}

if (!function_exists('jahitkuGetCart')) {
    function jahitkuGetCart(int $userId): array
    {
        if (!Schema::hasTable('cart_items')) {
            return [];
        }

        $rows = DB::table('cart_items')
            ->leftJoin('products', 'cart_items.product_id', '=', 'products.id')
            ->where('cart_items.user_id', $userId)
            ->select('cart_items.*', 'products.slug as product_slug')
            ->orderBy('cart_items.id')
            ->get();

        $cart = [];
        foreach ($rows as $row) {
            $key = (string) $row->id;
            $meta = is_string($row->meta) ? json_decode($row->meta, true) : ($row->meta ?? []);
            $slug = $row->product_slug ?? ($meta['slug'] ?? 'dress-a-line');

            $cart[$key] = [
                'id' => (int) $row->id,
                'product_id' => $row->product_id ? (int) $row->product_id : null,
                'slug' => $slug,
                'item_type' => $row->item_type ?? 'product',
                'name' => $row->name,
                'price' => (int) $row->price,
                'image' => $row->image ?? 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
                'color' => $row->color ?? '-',
                'size' => $row->size ?? '-',
                'qty' => (int) $row->qty,
                'meta' => is_array($meta) ? $meta : [],
            ];
        }

        return $cart;
    }
}

if (!function_exists('jahitkuCreateOrderFromCart')) {
    function jahitkuCreateOrderFromCart(
        int $userId,
        string $voucherCode = '',
        ?string $paymentMethod = null,
        ?string $paymentChannel = null,
        ?int $fallbackSubtotal = null
    ): array {
        $cartRows = DB::table('cart_items')->where('user_id', $userId)->get();
        $voucher = strtoupper(trim($voucherCode));

        $subtotal = 0;
        foreach ($cartRows as $item) {
            $subtotal += (int) $item->price * (int) $item->qty;
        }

        if ($cartRows->isEmpty() && $fallbackSubtotal !== null && $fallbackSubtotal > 0) {
            $subtotal = $fallbackSubtotal;
        }

        $discount = $voucher === 'JAHITKU10' ? (int) round($subtotal * 0.1) : 0;
        $finalTotal = max(0, $subtotal - $discount);
        $code = 'JK' . now()->format('YmdHis');

        DB::transaction(function () use (
            $userId,
            $cartRows,
            $code,
            $paymentMethod,
            $paymentChannel,
            $voucher,
            $subtotal,
            $discount,
            $finalTotal
        ) {
            $orderData = [
                'code' => $code,
                'user_id' => $userId,
                'status_group' => 'diproses',
                'status_text' => 'Sedang Diproses',
                'step' => 2,
                'payment_method' => $paymentMethod ?? 'Transfer Bank',
                'payment_channel' => $paymentChannel,
                'voucher_code' => $voucher !== '' ? $voucher : null,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $finalTotal,
                'ordered_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (Schema::hasColumn('orders', 'payment_status')) {
                $orderData['payment_status'] = 'paid';
            }

            $orderId = DB::table('orders')->insertGetId($orderData);

            if ($cartRows->isNotEmpty()) {
                $orderItems = [];
                foreach ($cartRows as $row) {
                    $orderItems[] = [
                        'order_id' => $orderId,
                        'product_id' => $row->product_id,
                        'item_type' => $row->item_type ?? 'product',
                        'item_name' => $row->name,
                        'variant_color' => $row->color,
                        'variant_size' => $row->size,
                        'unit_price' => (int) $row->price,
                        'qty' => (int) $row->qty,
                        'meta' => $row->meta,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('order_items')->insert($orderItems);
                DB::table('cart_items')->where('user_id', $userId)->delete();
            } else {
                DB::table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => null,
                    'item_type' => 'product',
                    'item_name' => 'Pesanan JahitKu',
                    'variant_color' => '-',
                    'variant_size' => '-',
                    'unit_price' => $finalTotal,
                    'qty' => 1,
                    'meta' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            if (Schema::hasTable('notifications')) {
                DB::table('notifications')->insert([
                    'user_id' => $userId,
                    'type' => 'pesanan',
                    'icon' => 'bag',
                    'title' => 'Pesanan #' . $code,
                    'message' => 'Pembayaran diterima. Pesananmu sedang diproses oleh tim JahitKu.',
                    'is_read' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return [
            'code' => $code,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'final_total' => $finalTotal,
        ];
    }
}

if (!function_exists('jahitkuGetUserOrders')) {
    function jahitkuGetUserOrders(int $userId): array
    {
        if (!Schema::hasTable('orders') || !Schema::hasTable('order_items')) {
            return [];
        }

        $orders = DB::table('orders')
            ->where('user_id', $userId)
            ->orderByDesc('ordered_at')
            ->orderByDesc('id')
            ->get();

        if ($orders->isEmpty()) {
            return [];
        }

        $itemsByOrder = DB::table('order_items')
            ->whereIn('order_id', $orders->pluck('id'))
            ->orderBy('id')
            ->get()
            ->groupBy('order_id');

        $result = [];
        foreach ($orders as $order) {
            $items = $itemsByOrder->get($order->id, collect());
            $totalQty = (int) $items->sum('qty');
            $orderedAt = $order->ordered_at ? Carbon::parse($order->ordered_at) : Carbon::parse($order->created_at);

            $result[] = [
                'id' => (int) $order->id,
                'code' => $order->code,
                'date_label' => $orderedAt->format('d M Y') . ' . ' . max(1, $totalQty) . ' Produk',
                'total' => (int) $order->total_amount,
                'status_group' => $order->status_group,
                'status_text' => $order->status_text,
                'payment_status' => $order->payment_status ?? 'pending',
                'step' => (int) $order->step,
                'ordered_at' => $orderedAt->format('d M Y, H:i'),
                'items' => $items->pluck('item_name')->all(),
                'first_item_summary' => $items->first()
                    ? $items->first()->item_name . ' (' . ($items->first()->variant_color ?? '-') . ', ' . ($items->first()->variant_size ?? '-') . ')'
                    : 'Pesanan JahitKu',
            ];
        }

        return $result;
    }
}

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/kustom-pakaian', function () {
    $profile = jahitkuActiveProfile();

    return view('kustom-pakaian', [
        'recipientName' => $profile['name'],
        'recipientPhone' => $profile['phone'],
        'recipientAddress' => $profile['address'],
    ]);
})->middleware(['auth'])->name('kustom.pakaian');

Route::post('/kustom-pakaian/checkout', function (Request $request) {
    $data = $request->validate([
        'title' => ['required', 'string'],
        'category' => ['nullable', 'string'],
        'fabric' => ['required', 'string'],
        'color' => ['required', 'string'],
        'size_summary' => ['required', 'string'],
        'notes' => ['nullable', 'string'],
        'total' => ['required', 'integer', 'min:10000'],
    ]);

    $userId = (int) Auth::id();
    $products = jahitkuProducts();
    $defaultProductId = $products['dress-a-line']['id'] ?? null;

    DB::table('cart_items')->insert([
        'user_id' => $userId,
        'product_id' => $defaultProductId,
        'item_type' => 'custom',
        'name' => $data['title'] . ' (' . $data['fabric'] . ')',
        'price' => (int) $data['total'],
        'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=600&q=80',
        'color' => $data['color'],
        'size' => $data['size_summary'],
        'qty' => 1,
        'meta' => json_encode([
            'slug' => 'dress-a-line',
            'category' => $data['category'] ?? null,
            'fabric' => $data['fabric'],
            'notes' => $data['notes'] ?? null,
        ]),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('kustom.pakaian')->with('notif_custom', 'Pesanan kustom pakaian berhasil masuk ke keranjang!');
})->middleware(['auth'])->name('kustom.checkout');

Route::get('/permak-pakaian', function () {
    $profile = jahitkuActiveProfile();

    return view('permak-pakaian', [
        'defaultAddress' => $profile['address'],
    ]);
})->middleware(['auth'])->name('permak.pakaian');

Route::post('/permak-pakaian/submit', function (Request $request) {
    $data = $request->validate([
        'service_name' => ['required', 'string'],
        'service_price' => ['required', 'integer', 'min:5000'],
        'garment_type' => ['required', 'string'],
        'notes' => ['nullable', 'string'],
        'delivery_method' => ['required', 'in:Antar ke toko,Jemput ke rumah'],
        'address' => ['nullable', 'string'],
    ]);

    $pickupFee = $data['delivery_method'] === 'Jemput ke rumah' ? 15000 : 0;
    $totalPrice = (int) $data['service_price'] + $pickupFee;
    $userId = (int) Auth::id();
    $products = jahitkuProducts();
    $defaultProductId = $products['kemeja-linen']['id'] ?? null;

    DB::table('cart_items')->insert([
        'user_id' => $userId,
        'product_id' => $defaultProductId,
        'item_type' => 'alteration',
        'name' => 'Permak: ' . $data['service_name'] . ' (' . $data['garment_type'] . ')',
        'price' => $totalPrice,
        'image' => 'https://images.unsplash.com/photo-1551488831-00ddcb6c6bd3?auto=format&fit=crop&w=600&q=80',
        'color' => '#5E1418',
        'size' => $data['delivery_method'],
        'qty' => 1,
        'meta' => json_encode([
            'slug' => 'kemeja-linen',
            'service_name' => $data['service_name'],
            'garment_type' => $data['garment_type'],
            'delivery_method' => $data['delivery_method'],
            'pickup_fee' => $pickupFee,
            'address' => $data['address'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return redirect()->route('permak.pakaian')->with(
        'notif_permak',
        'Layanan permak (' . $data['service_name'] . ') berhasil ditambahkan ke keranjang!'
    );
})->middleware(['auth'])->name('permak.submit');

Route::get('/keranjang', function () {
    $cart = jahitkuGetCart((int) Auth::id());

    return view('keranjang', [
        'cartItems' => $cart,
    ]);
})->middleware(['auth'])->name('keranjang');

Route::post('/keranjang/update/{key}', function (Request $request, string $key) {
    $userId = (int) Auth::id();
    $item = DB::table('cart_items')
        ->where('id', $key)
        ->where('user_id', $userId)
        ->first();

    if (!$item) {
        return redirect()->route('keranjang');
    }

    $action = $request->input('action');

    if ($action === 'inc') {
        DB::table('cart_items')
            ->where('id', $item->id)
            ->update([
                'qty' => (int) $item->qty + 1,
                'updated_at' => now(),
            ]);
    } elseif ($action === 'dec') {
        $nextQty = (int) $item->qty - 1;
        if ($nextQty <= 0) {
            DB::table('cart_items')->where('id', $item->id)->delete();
        } else {
            DB::table('cart_items')
                ->where('id', $item->id)
                ->update([
                    'qty' => $nextQty,
                    'updated_at' => now(),
                ]);
        }
    } elseif ($action === 'remove') {
        DB::table('cart_items')->where('id', $item->id)->delete();
    }

    return redirect()->route('keranjang');
})->middleware(['auth'])->name('keranjang.update');

Route::post('/keranjang/checkout', function (Request $request) {
    $userId = (int) Auth::id();
    $hasCart = DB::table('cart_items')->where('user_id', $userId)->exists();

    if (!$hasCart) {
        return redirect()->route('keranjang')->with('notif_cart', 'Keranjang masih kosong.');
    }

    $result = jahitkuCreateOrderFromCart(
        $userId,
        (string) $request->input('voucher_code', ''),
        'Checkout Langsung',
        null
    );

    return redirect()->route('keranjang')->with(
        'notif_cart',
        'Checkout berhasil! Kode Pesanan #' . $result['code'] . ' — Total dibayar Rp ' . number_format($result['final_total'], 0, ',', '.') . '.'
    );
})->middleware(['auth'])->name('keranjang.checkout');

Route::get('/katalog', function () {
    return view('katalog', [
        'items' => jahitkuProducts(),
    ]);
})->middleware(['auth'])->name('katalog');

Route::get('/produk/{slug}', function (string $slug) {
    $products = jahitkuProducts();
    abort_unless(isset($products[$slug]), 404);

    $userId = (int) Auth::id();
    $product = $products[$slug];
    $wishlist = jahitkuGetWishlist($userId);
    $cart = jahitkuGetCart($userId);

    return view('produk-detail', [
        'product' => $product,
        'isWishlisted' => array_key_exists($slug, $wishlist),
        'cartCount' => collect($cart)->sum('qty'),
        'wishlistCount' => count($wishlist),
    ]);
})->middleware(['auth'])->name('produk.detail');

Route::post('/keranjang/tambah', function (Request $request) {
    $data = $request->validate([
        'slug' => ['required', 'string'],
        'color' => ['nullable', 'string'],
        'size' => ['nullable', 'string'],
    ]);

    $products = jahitkuProducts();
    abort_unless(isset($products[$data['slug']]), 404);
    $product = $products[$data['slug']];

    $color = $data['color'] ?? ($product['colors'][0] ?? '#111111');
    $size = $data['size'] ?? ($product['sizes'][0] ?? 'M');
    $userId = (int) Auth::id();
    $productId = $product['id'] ?? null;

    $existing = DB::table('cart_items')
        ->where('user_id', $userId)
        ->where('item_type', 'product')
        ->where('name', $product['name'])
        ->where('color', $color)
        ->where('size', $size)
        ->first();

    if ($existing) {
        DB::table('cart_items')
            ->where('id', $existing->id)
            ->update([
                'qty' => (int) $existing->qty + 1,
                'updated_at' => now(),
            ]);
    } else {
        DB::table('cart_items')->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'item_type' => 'product',
            'name' => $product['name'],
            'price' => (int) $product['price'],
            'image' => $product['image'],
            'color' => $color,
            'size' => $size,
            'qty' => 1,
            'meta' => json_encode(['slug' => $product['slug']]),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return back()->with('notif_cart', 'Produk berhasil dimasukkan ke keranjang...');
})->middleware(['auth'])->name('keranjang.tambah');

Route::post('/wishlist/toggle', function (Request $request) {
    $data = $request->validate([
        'slug' => ['required', 'string'],
    ]);

    $products = jahitkuProducts();
    abort_unless(isset($products[$data['slug']]), 404);
    $product = $products[$data['slug']];

    $userId = (int) Auth::id();
    $productId = $product['id'] ?? null;

    if (!$productId || !Schema::hasTable('wishlists')) {
        return back()->with('notif_wishlist', 'Wishlist belum dapat diakses.');
    }

    $exists = DB::table('wishlists')
        ->where('user_id', $userId)
        ->where('product_id', $productId)
        ->exists();

    if ($exists) {
        DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->delete();

        return back()->with('notif_wishlist', 'Produk dihapus dari Wishlist anda...');
    }

    DB::table('wishlists')->insert([
        'user_id' => $userId,
        'product_id' => $productId,
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return back()->with('notif_wishlist', 'Produk berhasil dimasukkan ke Wishlist anda...');
})->middleware(['auth'])->name('wishlist.toggle');

Route::get('/pembayaran', function () {
    $cart = jahitkuGetCart((int) Auth::id());
    $subtotal = 0;

    foreach ($cart as $item) {
        $subtotal += (int) ($item['price'] ?? 0) * (int) ($item['qty'] ?? 1);
    }

    if ($subtotal === 0) {
        $subtotal = 625000;
    }

    return view('pembayaran', [
        'subtotal' => $subtotal,
        'hasCartItems' => !empty($cart),
    ]);
})->middleware(['auth'])->name('pembayaran');

Route::post('/pembayaran/proses', function (Request $request) {
    $data = $request->validate([
        'payment_method' => ['required', 'string'],
        'payment_channel' => ['nullable', 'string'],
        'voucher_code' => ['nullable', 'string'],
        'subtotal' => ['required', 'integer', 'min:0'],
    ]);

    $result = jahitkuCreateOrderFromCart(
        (int) Auth::id(),
        (string) ($data['voucher_code'] ?? ''),
        $data['payment_method'],
        $data['payment_channel'] ?? null,
        (int) $data['subtotal']
    );

    return redirect()->route('pembayaran')->with(
        'payment_success',
        'Pembayaran berhasil via ' . $data['payment_method'] . ($data['payment_channel'] ? ' (' . $data['payment_channel'] . ')' : '') . ' [#' . $result['code'] . '] — Rp ' . number_format($result['final_total'], 0, ',', '.')
    );
})->middleware(['auth'])->name('pembayaran.proses');

Route::post('/pembayaran/snap-token', function (Request $request) {
    $data = $request->validate([
        'order_code' => ['nullable', 'string'],
        'payment_method' => ['nullable', 'string'],
        'payment_channel' => ['nullable', 'string'],
        'voucher_code' => ['nullable', 'string'],
        'subtotal' => ['required', 'integer', 'min:1000'],
    ]);

    $user = Auth::user();
    $userId = (int) $user->id;

    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);
    \Midtrans\Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
    \Midtrans\Config::$is3ds = (bool) config('midtrans.is_3ds', true);

    if (!empty($data['order_code'])) {
        $existingOrder = DB::table('orders')
            ->where('code', $data['order_code'])
            ->where('user_id', $userId)
            ->first();

        if (!$existingOrder) {
            return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
        }

        $finalTotal = max(1000, (int) $existingOrder->total_amount);
        $newCode = 'JK' . now()->format('YmdHis') . rand(10, 99);

        $params = [
            'transaction_details' => [
                'order_id' => $newCode,
                'gross_amount' => $finalTotal,
            ],
            'item_details' => [[
                'id' => 'ORDER-' . $existingOrder->code,
                'price' => $finalTotal,
                'quantity' => 1,
                'name' => mb_substr('Pembayaran Pesanan #' . $existingOrder->code, 0, 50),
            ]],
            'customer_details' => [
                'first_name' => $user->name ?? 'Putri Aprilia',
                'email' => $user->email ?? 'putri@example.com',
                'phone' => $user->phone ?? '081234567890',
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (\Throwable $e) {
            return response()->json([
                'message' => 'Gagal membuat Snap Token Midtrans: ' . $e->getMessage(),
            ], 500);
        }

        $updateOrder = [
            'code' => $newCode,
            'updated_at' => now(),
        ];
        if (Schema::hasColumn('orders', 'snap_token')) {
            $updateOrder['snap_token'] = $snapToken;
        }
        DB::table('orders')->where('id', $existingOrder->id)->update($updateOrder);

        return response()->json([
            'snap_token' => $snapToken,
            'order_code' => $newCode,
            'total_amount' => $finalTotal,
        ]);
    }

    $cartRows = DB::table('cart_items')->where('user_id', $userId)->get();
    $voucher = strtoupper(trim((string) ($data['voucher_code'] ?? '')));

    $subtotal = 0;
    foreach ($cartRows as $item) {
        $subtotal += (int) $item->price * (int) $item->qty;
    }

    if ($subtotal <= 0) {
        $subtotal = (int) $data['subtotal'];
    }

    $discount = $voucher === 'JAHITKU10' ? (int) round($subtotal * 0.1) : 0;
    $finalTotal = max(1000, $subtotal - $discount);
    $code = 'JK' . now()->format('YmdHis');

    $itemDetails = [];
    if ($cartRows->isNotEmpty()) {
        foreach ($cartRows as $row) {
            $itemDetails[] = [
                'id' => (string) ($row->product_id ?? $row->id),
                'price' => (int) $row->price,
                'quantity' => (int) $row->qty,
                'name' => mb_substr((string) $row->name, 0, 50),
            ];
        }
        if ($discount > 0) {
            $itemDetails[] = [
                'id' => 'VOUCHER-JAHITKU10',
                'price' => -$discount,
                'quantity' => 1,
                'name' => 'Diskon Voucher JAHITKU10',
            ];
        }
    } else {
        $itemDetails[] = [
            'id' => 'ORDER-' . $code,
            'price' => $finalTotal,
            'quantity' => 1,
            'name' => 'Pesanan JahitKu',
        ];
    }

    $params = [
        'transaction_details' => [
            'order_id' => $code,
            'gross_amount' => $finalTotal,
        ],
        'item_details' => $itemDetails,
        'customer_details' => [
            'first_name' => $user->name ?? 'Putri Aprilia',
            'email' => $user->email ?? 'putri@example.com',
            'phone' => $user->phone ?? '081234567890',
        ],
    ];

    try {
        $snapToken = \Midtrans\Snap::getSnapToken($params);
    } catch (\Throwable $e) {
        return response()->json([
            'message' => 'Gagal membuat Snap Token Midtrans: ' . $e->getMessage(),
        ], 500);
    }

    DB::transaction(function () use (
        $userId,
        $cartRows,
        $code,
        $data,
        $voucher,
        $subtotal,
        $discount,
        $finalTotal,
        $snapToken
    ) {
        $orderData = [
            'code' => $code,
            'user_id' => $userId,
            'status_group' => 'menunggu',
            'status_text' => 'Menunggu Pembayaran',
            'step' => 1,
            'payment_method' => $data['payment_method'] ?? 'Midtrans Snap',
            'payment_channel' => $data['payment_channel'] ?? null,
            'voucher_code' => $voucher !== '' ? $voucher : null,
            'subtotal' => $subtotal,
            'discount_amount' => $discount,
            'total_amount' => $finalTotal,
            'ordered_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('orders', 'payment_status')) {
            $orderData['payment_status'] = 'pending';
        }
        if (Schema::hasColumn('orders', 'snap_token')) {
            $orderData['snap_token'] = $snapToken;
        }

        $orderId = DB::table('orders')->insertGetId($orderData);

        if ($cartRows->isNotEmpty()) {
            $orderItems = [];
            foreach ($cartRows as $row) {
                $orderItems[] = [
                    'order_id' => $orderId,
                    'product_id' => $row->product_id,
                    'item_type' => $row->item_type ?? 'product',
                    'item_name' => $row->name,
                    'variant_color' => $row->color,
                    'variant_size' => $row->size,
                    'unit_price' => (int) $row->price,
                    'qty' => (int) $row->qty,
                    'meta' => $row->meta,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            DB::table('order_items')->insert($orderItems);
        } else {
            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_id' => null,
                'item_type' => 'product',
                'item_name' => 'Pesanan JahitKu',
                'variant_color' => '-',
                'variant_size' => '-',
                'unit_price' => $finalTotal,
                'qty' => 1,
                'meta' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    });

    return response()->json([
        'snap_token' => $snapToken,
        'order_code' => $code,
        'total_amount' => $finalTotal,
    ]);
})->middleware(['auth'])->name('pembayaran.snap.token');

Route::post('/pembayaran/midtrans-status', function (Request $request) {
    $data = $request->validate([
        'order_code' => ['required', 'string'],
        'status' => ['required', 'in:paid,pending,failed'],
        'payment_type' => ['nullable', 'string'],
    ]);

    $userId = (int) Auth::id();
    $order = DB::table('orders')
        ->where('code', $data['order_code'])
        ->where('user_id', $userId)
        ->first();

    if (!$order) {
        return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
    }

    $statusGroup = 'menunggu';
    $statusText = 'Menunggu Pembayaran';
    $step = 1;

    if ($data['status'] === 'paid') {
        $statusGroup = 'diproses';
        $statusText = 'Sedang Diproses';
        $step = 2;
        DB::table('cart_items')->where('user_id', $userId)->delete();
    } elseif ($data['status'] === 'failed') {
        $statusGroup = 'dibatalkan';
        $statusText = 'Pembayaran Gagal / Dibatalkan';
        $step = 1;
    }

    $updateData = [
        'payment_channel' => $data['payment_type'] ?? $order->payment_channel,
        'status_group' => $statusGroup,
        'status_text' => $statusText,
        'step' => $step,
        'updated_at' => now(),
    ];

    if (Schema::hasColumn('orders', 'payment_status')) {
        $updateData['payment_status'] = $data['status'];
    }

    DB::table('orders')
        ->where('id', $order->id)
        ->update($updateData);

    if ($data['status'] === 'paid' && Schema::hasTable('notifications')) {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => 'pesanan',
            'icon' => 'bag',
            'title' => 'Pembayaran Berhasil #' . $order->code,
            'message' => 'Pembayaran via Midtrans berhasil dikonfirmasi. Pesananmu sedang diproses.',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return response()->json(['ok' => true, 'status' => $data['status']]);
})->middleware(['auth'])->name('pembayaran.midtrans.status');

Route::post('/midtrans/callback', function (Request $request) {
    \Midtrans\Config::$serverKey = config('midtrans.server_key');
    \Midtrans\Config::$isProduction = (bool) config('midtrans.is_production', false);

    $payload = $request->all();
    $orderIdCode = $payload['order_id'] ?? null;
    $transactionStatus = $payload['transaction_status'] ?? null;
    $fraudStatus = $payload['fraud_status'] ?? null;

    if (!$orderIdCode || !$transactionStatus) {
        return response()->json(['message' => 'Invalid payload'], 400);
    }

    $order = DB::table('orders')->where('code', $orderIdCode)->first();
    if (!$order) {
        return response()->json(['message' => 'Order not found'], 404);
    }

    $paymentStatus = 'pending';
    $statusGroup = 'menunggu';
    $statusText = 'Menunggu Pembayaran';
    $step = 1;

    if ($transactionStatus === 'capture') {
        if ($fraudStatus === 'accept') {
            $paymentStatus = 'paid';
            $statusGroup = 'diproses';
            $statusText = 'Sedang Diproses';
            $step = 2;
        }
    } elseif ($transactionStatus === 'settlement') {
        $paymentStatus = 'paid';
        $statusGroup = 'diproses';
        $statusText = 'Sedang Diproses';
        $step = 2;
    } elseif ($transactionStatus === 'pending') {
        $paymentStatus = 'pending';
        $statusGroup = 'menunggu';
        $statusText = 'Menunggu Pembayaran';
        $step = 1;
    } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'], true)) {
        $paymentStatus = 'failed';
        $statusGroup = 'dibatalkan';
        $statusText = 'Pembayaran Gagal / Kedaluwarsa';
        $step = 1;
    }

    $updateData = [
        'payment_channel' => $payload['payment_type'] ?? $order->payment_channel,
        'status_group' => $statusGroup,
        'status_text' => $statusText,
        'step' => $step,
        'updated_at' => now(),
    ];

    if (Schema::hasColumn('orders', 'payment_status')) {
        $updateData['payment_status'] = $paymentStatus;
    }

    DB::table('orders')
        ->where('id', $order->id)
        ->update($updateData);

    return response()->json(['ok' => true]);
})->name('midtrans.callback');

Route::get('/notifikasi', function () {
    $userId = (int) Auth::id();

    if (Schema::hasTable('notifications')) {
        if (DB::table('notifications')->where('user_id', $userId)->doesntExist()) {
            DB::table('notifications')->insert([
                [
                    'user_id' => $userId,
                    'type' => 'pesanan',
                    'icon' => 'bag',
                    'title' => 'Pesanan #JK20260915',
                    'message' => 'Pesanan kamu sedang dalam perjalanan',
                    'is_read' => false,
                    'created_at' => now()->subHours(2),
                    'updated_at' => now()->subHours(2),
                ],
                [
                    'user_id' => $userId,
                    'type' => 'promo',
                    'icon' => 'discount',
                    'title' => 'Promo Spesial',
                    'message' => 'Diskon 20% untuk semua dress',
                    'is_read' => false,
                    'created_at' => now()->subHours(18),
                    'updated_at' => now()->subHours(18),
                ],
                [
                    'user_id' => $userId,
                    'type' => 'ulasan',
                    'icon' => 'review',
                    'title' => 'Ulasan Baru',
                    'message' => 'Bisa menilai memberi ulasan untuk Dress A-Line',
                    'is_read' => false,
                    'created_at' => now()->subDays(2),
                    'updated_at' => now()->subDays(2),
                ],
                [
                    'user_id' => $userId,
                    'type' => 'pengingat',
                    'icon' => 'wallet',
                    'title' => 'Pengingat',
                    'message' => 'Penyelesaian Checkout Keranjang anda',
                    'is_read' => false,
                    'created_at' => now()->subDays(4),
                    'updated_at' => now()->subDays(4),
                ],
            ]);
        }

        $rows = DB::table('notifications')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        $notifications = $rows->map(function ($row) {
            return [
                'id' => (int) $row->id,
                'type' => $row->type,
                'icon' => $row->icon,
                'title' => $row->title,
                'message' => $row->message,
                'time' => Carbon::parse($row->created_at)->diffForHumans(),
            ];
        })->all();
    } else {
        $notifications = [];
    }

    return view('notifikasi', [
        'notifications' => $notifications,
    ]);
})->middleware(['auth'])->name('notifikasi');

Route::get('/akun', function () {
    $userId = (int) Auth::id();
    $profile = jahitkuActiveProfile();
    $wishlist = jahitkuGetWishlist($userId);
    $userOrders = jahitkuGetUserOrders($userId);

    $orders = collect($userOrders)->take(3)->map(function ($order) {
        return [
            'code' => $order['code'],
            'title' => $order['first_item_summary'],
            'status' => $order['status_text'],
            'total' => $order['total'],
        ];
    })->all();

    $addresses = [
        [
            'label' => 'Alamat Utama',
            'recipient' => $profile['name'],
            'detail' => $profile['address'],
        ],
    ];

    $faqs = [
        [
            'q' => 'Berapa lama estimasi pengerjaan pakaian kustom?',
            'a' => 'Umumnya 5–10 hari kerja tergantung kerumitan model dan ketersediaan bahan.',
        ],
        [
            'q' => 'Bagaimana cara mengajukan permak pakaian?',
            'a' => 'Masuk ke menu Permak Pakaian, pilih jenis layanan dan pakaian, unggah foto bila perlu, lalu atur antar/jemput.',
        ],
    ];

    return view('akun', [
        'wishlistItems' => $wishlist,
        'orders' => $orders,
        'addresses' => $addresses,
        'faqs' => $faqs,
    ]);
})->middleware(['auth'])->name('akun');

Route::get('/pesanan-saya', function () {
    $orders = jahitkuGetUserOrders((int) Auth::id());

    return view('pesanan-saya', ['orders' => $orders]);
})->middleware(['auth'])->name('pesanan.saya');

Route::post('/pesanan-saya/{code}/simulasi-bayar', function (string $code) {
    if (config('midtrans.is_production', false)) {
        return response()->json(['message' => 'Simulasi hanya tersedia pada mode Sandbox.'], 403);
    }

    $userId = (int) Auth::id();
    $order = DB::table('orders')
        ->where('code', $code)
        ->where('user_id', $userId)
        ->first();

    if (!$order) {
        return response()->json(['message' => 'Pesanan tidak ditemukan.'], 404);
    }

    $updateData = [
        'payment_channel' => $order->payment_channel ?: 'sandbox_instant_sim',
        'status_group' => 'diproses',
        'status_text' => 'Sedang Diproses',
        'step' => 2,
        'updated_at' => now(),
    ];

    if (Schema::hasColumn('orders', 'payment_status')) {
        $updateData['payment_status'] = 'paid';
    }

    DB::table('orders')
        ->where('id', $order->id)
        ->update($updateData);

    DB::table('cart_items')->where('user_id', $userId)->delete();

    if (Schema::hasTable('notifications')) {
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => 'pesanan',
            'icon' => 'bag',
            'title' => 'Pembayaran Berhasil #' . $order->code,
            'message' => 'Pembayaran simulasi Sandbox berhasil dikonfirmasi. Pesananmu sedang diproses.',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return response()->json(['ok' => true]);
})->middleware(['auth'])->name('pesanan.simulasi.bayar');

Route::get('/lacak-pesanan/{code?}', function (?string $code = null) {
    $orders = jahitkuGetUserOrders((int) Auth::id());
    $selected = collect($orders)->firstWhere('code', $code) ?? ($orders[0] ?? [
        'code' => 'JK20260915',
        'ordered_at' => now()->format('d M Y, H:i'),
        'step' => 2,
    ]);

    return view('lacak-pesanan', ['order' => $selected]);
})->middleware(['auth'])->name('lacak.pesanan');

Route::get('/ulasan', function () {
    $products = jahitkuProducts();
    $featured = $products['dress-a-line'] ?? reset($products);
    $reviews = [];

    if (Schema::hasTable('reviews')) {
        $rows = DB::table('reviews')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        foreach ($rows as $row) {
            $photos = is_string($row->photos) ? json_decode($row->photos, true) : ($row->photos ?? []);
            $reviews[] = [
                'id' => (int) $row->id,
                'author' => $row->author_name,
                'time' => Carbon::parse($row->created_at)->format('d M Y'),
                'rating' => (int) $row->rating,
                'has_photo' => is_array($photos) && !empty($photos),
                'comment' => $row->comment ?? '',
                'photos' => is_array($photos) ? $photos : [],
            ];
        }
    }

    if (empty($reviews)) {
        $reviews = [
            [
                'id' => 1,
                'author' => 'Siti Rahmawati',
                'time' => '17 Sep 2026',
                'rating' => 5,
                'has_photo' => true,
                'comment' => 'Bentuknya pas, adem dan nyaman dipakai untuk acara. Recommended!',
                'photos' => [
                    'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=240&q=80',
                    'https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&fit=crop&w=240&q=80',
                ],
            ],
            [
                'id' => 2,
                'author' => 'Rina Amalia',
                'time' => '15 Sep 2026',
                'rating' => 5,
                'has_photo' => false,
                'comment' => 'Warnanya cantik banget, sesuai dengan gambarnya.',
            ],
            [
                'id' => 3,
                'author' => 'Dina Lestari',
                'time' => '09 Sep 2026',
                'rating' => 5,
                'has_photo' => false,
                'comment' => 'Kualitas bahan & jahitan bagus banget. Bakal order lagi!',
            ],
        ];
    }

    return view('ulasan', [
        'productName' => $featured['name'] ?? 'Dress A - Line',
        'productPrice' => $featured['price'] ?? 250000,
        'productImage' => $featured['image'] ?? 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=300&q=80',
        'reviews' => $reviews,
    ]);
})->middleware(['auth'])->name('ulasan');

Route::get('/beri-ulasan', function () {
    return view('beri-ulasan', [
        'storeName' => 'JAHITKU Official',
    ]);
})->middleware(['auth'])->name('beri.ulasan');

Route::post('/beri-ulasan', function (Request $request) {
    $data = $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'comment' => ['nullable', 'string', 'max:500'],
    ]);

    $user = Auth::user();
    $products = jahitkuProducts();
    $defaultProductId = $products['dress-a-line']['id'] ?? null;

    if (Schema::hasTable('reviews') && $user) {
        DB::table('reviews')->insert([
            'user_id' => $user->id,
            'product_id' => $defaultProductId,
            'author_name' => $user->name ?? 'Putri Aprilia',
            'rating' => (int) $data['rating'],
            'comment' => trim((string) ($data['comment'] ?? '')) ?: 'Pengalaman belanja memuaskan.',
            'photos' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    return redirect()->route('beri.ulasan')->with('review_thanks', 'Terimakasih atas ulasan anda...');
})->middleware(['auth'])->name('beri.ulasan.simpan');

Route::get('/chat-room', function (Request $request) {
    $userId = (int) Auth::id();
    $productName = $request->query('produk');
    $productPrice = $request->query('harga');
    $productColor = $request->query('warna');
    $productSize = $request->query('ukuran');

    if (Schema::hasTable('chat_messages')) {
        if (DB::table('chat_messages')->where('user_id', $userId)->doesntExist()) {
            DB::table('chat_messages')->insert([
                [
                    'user_id' => $userId,
                    'sender' => 'bot',
                    'message' => "Halo! 👋\nSelamat Datang di Jahitku Official.\nAda yang bisa kami bantu hari ini?",
                    'product_context' => null,
                    'created_at' => now()->subMinutes(10),
                    'updated_at' => now()->subMinutes(10),
                ],
                [
                    'user_id' => $userId,
                    'sender' => 'user',
                    'message' => 'Halo kak, saya mau tanya tentang layanan permak pakaian.',
                    'product_context' => null,
                    'created_at' => now()->subMinutes(8),
                    'updated_at' => now()->subMinutes(8),
                ],
                [
                    'user_id' => $userId,
                    'sender' => 'bot',
                    'message' => "Tentu kak 👍\nUntuk permak, kami menyediakan layanan seperti mengecilkan ukuran, menambahkan kancing, dan mengganti resleting.",
                    'product_context' => null,
                    'created_at' => now()->subMinutes(7),
                    'updated_at' => now()->subMinutes(7),
                ],
            ]);
        }

        if ($productName) {
            $variantText = trim(($productColor ?? '') . ($productColor && $productSize ? ' . ' : '') . ($productSize ?? ''));
            $detailInfo = $productName
                . ($productPrice ? ' (Rp ' . number_format((int) $productPrice, 0, ',', '.') . ')' : '')
                . ($variantText !== '' ? ' — ' . $variantText : '');

            $markerText = 'Halo kak, saya mau tanya produk: ' . $detailInfo;
            $lastRow = DB::table('chat_messages')
                ->where('user_id', $userId)
                ->orderByDesc('id')
                ->first();

            if (!$lastRow || $lastRow->message !== $markerText) {
                $contextJson = json_encode([
                    'produk' => $productName,
                    'harga' => $productPrice,
                    'warna' => $productColor,
                    'ukuran' => $productSize,
                ]);

                DB::table('chat_messages')->insert([
                    [
                        'user_id' => $userId,
                        'sender' => 'user',
                        'message' => $markerText,
                        'product_context' => $contextJson,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                    [
                        'user_id' => $userId,
                        'sender' => 'bot',
                        'message' => "Halo kak! Untuk {$productName}, silakan tanyakan detail ukuran, ketersediaan stok, atau request khusus ya.",
                        'product_context' => $contextJson,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ],
                ]);
            }
        }

        $messages = DB::table('chat_messages')
            ->where('user_id', $userId)
            ->orderBy('id')
            ->get()
            ->map(function ($row) {
                return [
                    'sender' => $row->sender,
                    'text' => $row->message,
                    'time' => Carbon::parse($row->created_at)->format('d M , H:i'),
                ];
            })->all();
    } else {
        $messages = [];
    }

    return view('chat-room', [
        'messages' => $messages,
        'activeProduct' => $productName,
    ]);
})->middleware(['auth'])->name('chat.room');

Route::post('/chat-room', function (Request $request) {
    $data = $request->validate([
        'message' => ['required', 'string', 'max:500'],
    ]);

    $userId = (int) Auth::id();

    if (Schema::hasTable('chat_messages')) {
        DB::table('chat_messages')->insert([
            [
                'user_id' => $userId,
                'sender' => 'user',
                'message' => trim($data['message']),
                'product_context' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => $userId,
                'sender' => 'bot',
                'message' => 'Baik kak, pesan sudah diterima admin Jahitku Official. Detail ukuran & foto pakaian bisa langsung dikirim di sini ya.',
                'product_context' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    return redirect()->route('chat.room');
})->middleware(['auth'])->name('chat.room.kirim');

Route::get('/wishlist', function () {
    $wishlist = jahitkuGetWishlist((int) Auth::id());

    return view('wishlist', [
        'wishlistItems' => $wishlist,
    ]);
})->middleware(['auth'])->name('wishlist');

Route::post('/wishlist/hapus/{slug}', function (string $slug) {
    $userId = (int) Auth::id();
    $product = DB::table('products')->where('slug', $slug)->first();

    if ($product && Schema::hasTable('wishlists')) {
        DB::table('wishlists')
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->delete();
    }

    return redirect()->route('wishlist');
})->middleware(['auth'])->name('wishlist.hapus');

Route::post('/akun/profil', function (Request $request) {
    $user = Auth::user();

    $data = $request->validate([
        'name' => ['required', 'string', 'max:120'],
        'email' => ['required', 'email', 'max:150', 'unique:users,email,' . ($user->id ?? 'NULL')],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string', 'max:300'],
    ]);

    if ($user) {
        $user->update([
            'name' => trim($data['name']),
            'email' => trim($data['email']),
            'phone' => trim((string) ($data['phone'] ?? '')),
            'address' => trim((string) ($data['address'] ?? '')),
        ]);
    }

    return redirect()->route('akun')->with('notif_profil', 'Profil berhasil diperbarui.');
})->middleware(['auth'])->name('akun.profil.update');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';