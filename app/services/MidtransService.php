<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransService
{
    public function configure(): void
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds = (bool) config('midtrans.is_3ds', true);
    }

    public function createSnapTokenForExistingOrder(
        string $orderCode,
        string $newTransactionCode,
        int $finalTotal,
        object $user
    ): string {
        $this->configure();

        $params = [
            'transaction_details' => [
                'order_id' => $newTransactionCode,
                'gross_amount' => max(1000, $finalTotal),
            ],
            'item_details' => [[
                'id' => 'ORDER-' . $orderCode,
                'price' => max(1000, $finalTotal),
                'quantity' => 1,
                'name' => mb_substr('Pembayaran Pesanan #' . $orderCode, 0, 50),
            ]],
            'customer_details' => [
                'first_name' => $user->name ?? 'Putri Aprilia',
                'email' => $user->email ?? 'putri@example.com',
                'phone' => $user->phone ?? '081234567890',
            ],
        ];

        return Snap::getSnapToken($params);
    }

    public function createSnapTokenFromCart(
        string $orderCode,
        Collection $cartRows,
        int $discount,
        int $finalTotal,
        object $user
    ): string {
        $this->configure();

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
                'id' => 'ORDER-' . $orderCode,
                'price' => max(1000, $finalTotal),
                'quantity' => 1,
                'name' => 'Pesanan JahitKu',
            ];
        }

        $params = [
            'transaction_details' => [
                'order_id' => $orderCode,
                'gross_amount' => max(1000, $finalTotal),
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => $user->name ?? 'Putri Aprilia',
                'email' => $user->email ?? 'putri@example.com',
                'phone' => $user->phone ?? '081234567890',
            ],
        ];

        return Snap::getSnapToken($params);
    }
}