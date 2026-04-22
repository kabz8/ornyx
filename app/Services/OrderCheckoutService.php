<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class OrderCheckoutService
{
    public function process(array $payload, int $userId): Order
    {
        return DB::transaction(function () use ($payload, $userId) {
            $items = collect($payload['items']);
            $subtotal = $items->sum(function ($item) {
                return $item['quantity'] * $item['unit_price'];
            });
            $taxRate = (float) Setting::getValue('default_tax_rate', 0);
            $taxAmount = round(($subtotal * $taxRate) / 100, 2);
            $total = $subtotal + $taxAmount;

            if ($payload['payment_method'] === 'cash' && (float) $payload['amount_paid'] < $total) {
                abort(422, 'Amount paid is less than total.');
            }

            $order = Order::create([
                'order_number' => $this->nextOrderNumber(),
                'user_id' => $userId,
                'customer_name' => $payload['customer_name'] ?? null,
                'order_type' => $payload['order_type'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $total,
                'payment_method' => $payload['payment_method'],
                'payment_reference' => $payload['payment_reference'] ?? null,
                'amount_paid' => $payload['amount_paid'],
                'change_amount' => max(0, $payload['amount_paid'] - $total),
            ]);

            foreach ($items as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['product_id']);
                $quantity = (int) $item['quantity'];

                if ($product->stock_quantity < $quantity) {
                    abort(422, 'Insufficient stock for '.$product->name);
                }

                $previous = $product->stock_quantity;
                $product->decrement('stock_quantity', $quantity);
                $product->refresh();

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_price' => $item['unit_price'],
                    'quantity' => $quantity,
                    'line_total' => $item['unit_price'] * $quantity,
                ]);

                StockMovement::create([
                    'product_id' => $product->id,
                    'movement_type' => 'sale',
                    'quantity' => $quantity,
                    'previous_quantity' => $previous,
                    'new_quantity' => $product->stock_quantity,
                    'reason' => 'POS sale',
                    'user_id' => $userId,
                    'related_order_id' => $order->id,
                ]);
            }

            return $order->load(['items', 'user']);
        });
    }

    private function nextOrderNumber(): string
    {
        $nextId = ((int) Order::max('id')) + 1;
        return 'ORD-'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);
    }
}
