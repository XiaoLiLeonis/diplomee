<?php

namespace App\Services;

use App\Models\IntegrationLog;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockHistory;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class IntegrationService
{
    public function syncProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::updateOrCreate(
                ['external_id' => $data['external_id']],
                [
                    'category_id' => $data['category_id'] ?? Product::query()->value('category_id') ?? 1,
                    'name' => $data['name'],
                    'slug' => $data['slug'] ?? Str::slug($data['name'].'-'.$data['external_id']),
                    'botanical_name' => $data['botanical_name'] ?? null,
                    'description' => $data['description'] ?? '',
                    'extraction_method' => $data['extraction_method'] ?? null,
                    'country_of_origin' => $data['country_of_origin'] ?? null,
                    'volume_ml' => $data['volume_ml'] ?? 0,
                    'price' => $data['price'] ?? 0,
                    'stock_quantity' => $data['stock_quantity'] ?? 0,
                    'is_active' => $data['is_active'] ?? true,
                    'last_synced_at' => now(),
                ]
            );

            IntegrationLog::create([
                'direction' => 'incoming',
                'entity_type' => 'product',
                'entity_id' => $product->id,
                'external_id' => $product->external_id,
                'status' => 'success',
                'request_payload' => $data,
                'response_payload' => ['id' => $product->id],
            ]);

            return $product;
        });
    }

    public function syncStock(array $data): ?Product
    {
        return DB::transaction(function () use ($data) {
            $product = Product::where('external_id', $data['external_id'])->first();

            if (! $product) {
                IntegrationLog::create([
                    'direction' => 'incoming',
                    'entity_type' => 'stock',
                    'external_id' => $data['external_id'],
                    'status' => 'failed',
                    'request_payload' => $data,
                    'error_message' => 'Товар с указанным external_id не найден.',
                ]);
                return null;
            }

            $old = $product->stock_quantity;
            $product->update([
                'stock_quantity' => $data['stock_quantity'],
                'last_synced_at' => now(),
            ]);

            StockHistory::create([
                'product_id' => $product->id,
                'external_id' => $product->external_id,
                'old_quantity' => $old,
                'new_quantity' => $data['stock_quantity'],
                'source' => '1c',
            ]);

            IntegrationLog::create([
                'direction' => 'incoming',
                'entity_type' => 'stock',
                'entity_id' => $product->id,
                'external_id' => $product->external_id,
                'status' => 'success',
                'request_payload' => $data,
                'response_payload' => ['old_quantity' => $old, 'new_quantity' => $data['stock_quantity']],
            ]);

            return $product;
        });
    }

    public function syncPrice(array $data): ?Product
    {
        $product = Product::where('external_id', $data['external_id'])->first();

        if (! $product) {
            IntegrationLog::create([
                'direction' => 'incoming',
                'entity_type' => 'price',
                'external_id' => $data['external_id'],
                'status' => 'failed',
                'request_payload' => $data,
                'error_message' => 'Товар с указанным external_id не найден.',
            ]);
            return null;
        }

        $old = $product->price;
        $product->update([
            'price' => $data['price'],
            'last_synced_at' => now(),
        ]);

        IntegrationLog::create([
            'direction' => 'incoming',
            'entity_type' => 'price',
            'entity_id' => $product->id,
            'external_id' => $product->external_id,
            'status' => 'success',
            'request_payload' => $data,
            'response_payload' => ['old_price' => $old, 'new_price' => $data['price']],
        ]);

        return $product;
    }

    public function orderPayload(Order $order): array
    {
        $order->load('items.product');

        return [
            'site_order_id' => $order->id,
            'customer' => [
                'name' => $order->customer_name,
                'phone' => $order->customer_phone,
                'email' => $order->customer_email,
                'delivery_address' => $order->delivery_address,
                'comment' => $order->comment,
            ],
            'status' => $order->status,
            'total_amount' => (float) $order->total_amount,
            'items' => $order->items->map(fn ($item) => [
                'product_id' => $item->product_id,
                'external_id' => $item->product?->external_id,
                'name' => $item->product_name_snapshot,
                'price' => (float) $item->price_snapshot,
                'quantity' => $item->quantity,
                'subtotal' => (float) $item->subtotal,
            ])->values(),
        ];
    }
}
