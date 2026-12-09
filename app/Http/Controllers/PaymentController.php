<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService,
        protected OrderService $orderService
    ) {}

    public function index()
    {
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
    }

    public function process(Request $request)
    {
        $data = $request->validate([
            'payment_method' => ['required', 'string'],
            'payment_channel' => ['nullable', 'string'],
            'voucher_code' => ['nullable', 'string'],
            'subtotal' => ['required', 'integer', 'min:0'],
        ]);

        $result = $this->orderService->createOrderFromCart(
            userId: (int) Auth::id(),
            voucherCode: (string) ($data['voucher_code'] ?? ''),
            paymentMethod: $data['payment_method'],
            paymentChannel: $data['payment_channel'] ?? null,
            fallbackSubtotal: (int) $data['subtotal']
        );

        return redirect()->route('pembayaran')->with(
            'payment_success',
            'Pembayaran berhasil via ' . $data['payment_method'] . ($data['payment_channel'] ? ' (' . $data['payment_channel'] . ')' : '') . ' [#' . $result['code'] . '] — Rp ' . number_format($result['final_total'], 0, ',', '.')
        );
    }
    public function createSnapToken(Request $request)
    {
        $data = $request->validate([
            'order_code' => ['nullable', 'string'],
            'payment_method' => ['nullable', 'string'],
            'payment_channel' => ['nullable', 'string'],
            'voucher_code' => ['nullable', 'string'],
            'subtotal' => ['required', 'integer', 'min:1000'],
        ]);

        $user = Auth::user();
        $userId = (int) $user->id;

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

            try {
                $snapToken = $this->midtransService->createSnapTokenForExistingOrder(
                    $existingOrder->code,
                    $newCode,
                    $finalTotal,
                    $user
                );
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

        $subtotal = $this->orderService->calculateSubtotal($cartRows, (int) $data['subtotal']);
        $discount = $voucher === 'JAHITKU10' ? (int) round($subtotal * 0.1) : 0;
        $finalTotal = max(1000, $subtotal - $discount);
        $code = 'JK' . now()->format('YmdHis');

        try {
            $snapToken = $this->midtransService->createSnapTokenFromCart(
                $code,
                $cartRows,
                $discount,
                $finalTotal,
                $user
            );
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
    }

    public function updateStatus(Request $request)
    {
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

        if ($data['status'] === 'paid') {
            $this->orderService->createPaidNotification($userId, $order->code);
        }

        return response()->json(['ok' => true, 'status' => $data['status']]);
    }

    public function callback(Request $request)
    {
        $this->midtransService->configure();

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
    }
}