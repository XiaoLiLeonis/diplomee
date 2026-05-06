<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\StockHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class OrderService
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function createFromCart(array $data, ?Cart $cart = null): Order
    {
        $cart = ($cart ?? $this->cartService->currentCart())->load('items.product');

        if ($cart->items->isEmpty()) {
            throw new RuntimeException('Корзина пуста.');
        }

        return DB::transaction(function () use ($cart, $data) {
            $total = 0;
            foreach ($cart->items as $item) {
                if (! $item->product->isAvailable() || $item->quantity > $item->product->stock_quantity) {
                    throw new RuntimeException('Недостаточно товара: '.$item->product->name);
                }
                $total += (float) $item->product->price * $item->quantity;
            }

            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => Order::STATUS_NEW,
                'sync_status' => 'pending',
                'total_amount' => $total,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'customer_email' => $data['customer_email'] ?? null,
                'delivery_address' => $data['delivery_address'] ?? null,
                'comment' => $data['comment'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $oldStock = $product->stock_quantity;
                $subtotal = (float) $product->price * $item->quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'price_snapshot' => $product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock_quantity', $item->quantity);
                StockHistory::create([
                    'product_id' => $product->id,
                    'external_id' => $product->external_id,
                    'old_quantity' => $oldStock,
                    'new_quantity' => $oldStock - $item->quantity,
                    'source' => 'site_order',
                ]);
            }

            $cart->items()->delete();

            return $order->load('items.product');
        });
    }
}
