<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OrderService
{
    public function createOrderFromCart(
        int $userId,
        string $voucherCode = '',
        ?string $paymentMethod = null,
        ?string $paymentChannel = null,
        ?int $fallbackSubtotal = null,
        string $statusGroup = 'diproses',
        string $statusText = 'Sedang Diproses',
        int $step = 2,
        string $paymentStatus = 'paid',
        bool $clearCart = true
    ): array {
        $cartRows = DB::table('cart_items')->where('user_id', $userId)->get();
        $voucher = strtoupper(trim($voucherCode));

        $subtotal = $this->calculateSubtotal($cartRows, $fallbackSubtotal);
        $discount = $voucher === 'JAHITKU10' ? (int) round($subtotal * 0.1) : 0;
        $finalTotal = max(1000, $subtotal - $discount);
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
            $finalTotal,
            $statusGroup,
            $statusText,
            $step,
            $paymentStatus,
            $clearCart
        ) {
            $orderData = [
                'code' => $code,
                'user_id' => $userId,
                'status_group' => $statusGroup,
                'status_text' => $statusText,
                'step' => $step,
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
                $orderData['payment_status'] = $paymentStatus;
            }

            $orderId = DB::table('orders')->insertGetId($orderData);
            $this->insertOrderItems($orderId, $cartRows, $finalTotal);

            if ($clearCart && $cartRows->isNotEmpty()) {
                DB::table('cart_items')->where('user_id', $userId)->delete();
            }

            if ($paymentStatus === 'paid') {
                $this->createPaidNotification($userId, $code);
            }
        });

        return [
            'code' => $code,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'final_total' => $finalTotal,
        ];
    }

    public function calculateSubtotal(Collection $cartRows, ?int $fallbackSubtotal = null): int
    {
        $subtotal = 0;

        foreach ($cartRows as $item) {
            $subtotal += (int) $item->price * (int) $item->qty;
        }

        if ($cartRows->isEmpty() && $fallbackSubtotal !== null && $fallbackSubtotal > 0) {
            $subtotal = $fallbackSubtotal;
        }

        return $subtotal;
    }

    protected function insertOrderItems(int $orderId, Collection $cartRows, int $finalTotal): void
    {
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
            return;
        }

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

    public function createPaidNotification(int $userId, string $code): void
    {
        if (!Schema::hasTable('notifications')) {
            return;
        }

        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => 'pesanan',
            'icon' => 'bag',
            'title' => 'Pembayaran Berhasil #' . $code,
            'message' => 'Pembayaran berhasil dikonfirmasi. Pesananmu sedang diproses oleh tim JahitKu.',
            'is_read' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}