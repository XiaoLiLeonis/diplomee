<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\IntegrationLog;
use App\Models\Order;
use App\Services\IntegrationService;
use Illuminate\Http\Request;
use Throwable;

class IntegrationController extends Controller
{
    public function __construct(private readonly IntegrationService $integrationService)
    {
    }

    public function health()
    {
        return response()->json([
            'success' => true,
            'service' => 'aroma-shop-api',
            'time' => now()->toIso8601String(),
        ]);
    }

    public function productsSync(Request $request)
    {
        $items = $request->has('items') ? $request->input('items') : [$request->all()];
        $result = [];

        foreach ($items as $item) {
            $validated = validator($item, [
                'external_id' => ['required', 'string', 'max:100'],
                'category_id' => ['nullable', 'integer', 'exists:categories,id'],
                'name' => ['required', 'string', 'max:255'],
                'slug' => ['nullable', 'string', 'max:255'],
                'botanical_name' => ['nullable', 'string', 'max:255'],
                'description' => ['nullable', 'string'],
                'extraction_method' => ['nullable', 'string', 'max:150'],
                'country_of_origin' => ['nullable', 'string', 'max:150'],
                'volume_ml' => ['nullable', 'numeric', 'min:0'],
                'price' => ['nullable', 'numeric', 'min:0'],
                'stock_quantity' => ['nullable', 'integer', 'min:0'],
                'is_active' => ['nullable', 'boolean'],
            ])->validate();

            $product = $this->integrationService->syncProduct($validated);
            $result[] = ['external_id' => $product->external_id, 'product_id' => $product->id];
        }

        return response()->json(['success' => true, 'items' => $result]);
    }

    public function stocksSync(Request $request)
    {
        $items = $request->has('items') ? $request->input('items') : [$request->all()];
        $result = [];

        foreach ($items as $item) {
            $validated = validator($item, [
                'external_id' => ['required', 'string', 'max:100'],
                'stock_quantity' => ['required', 'integer', 'min:0'],
            ])->validate();

            $product = $this->integrationService->syncStock($validated);
            $result[] = ['external_id' => $validated['external_id'], 'updated' => (bool) $product];
        }

        return response()->json(['success' => true, 'items' => $result]);
    }

    public function pricesSync(Request $request)
    {
        $items = $request->has('items') ? $request->input('items') : [$request->all()];
        $result = [];

        foreach ($items as $item) {
            $validated = validator($item, [
                'external_id' => ['required', 'string', 'max:100'],
                'price' => ['required', 'numeric', 'min:0'],
            ])->validate();

            $product = $this->integrationService->syncPrice($validated);
            $result[] = ['external_id' => $validated['external_id'], 'updated' => (bool) $product];
        }

        return response()->json(['success' => true, 'items' => $result]);
    }

    public function pendingOrders()
    {
        $orders = Order::with('items.product')
            ->where('sync_status', 'pending')
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (Order $order) => $this->integrationService->orderPayload($order));

        IntegrationLog::create([
            'direction' => 'outgoing',
            'entity_type' => 'order',
            'status' => 'success',
            'request_payload' => ['action' => 'pending_orders'],
            'response_payload' => ['count' => $orders->count()],
        ]);

        return response()->json(['success' => true, 'orders' => $orders]);
    }

    public function syncResult(Request $request, Order $order)
    {
        $data = $request->validate([
            'success' => ['required', 'boolean'],
            'one_c_order_id' => ['nullable', 'string', 'max:100'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $order->update([
            'sync_status' => $data['success'] ? 'success' : 'failed',
            'one_c_order_id' => $data['one_c_order_id'] ?? $order->one_c_order_id,
            'synced_at' => $data['success'] ? now() : null,
        ]);

        IntegrationLog::create([
            'direction' => 'incoming',
            'entity_type' => 'order',
            'entity_id' => $order->id,
            'external_id' => $data['one_c_order_id'] ?? null,
            'status' => $data['success'] ? 'success' : 'failed',
            'request_payload' => $data,
            'response_payload' => ['order_id' => $order->id],
            'error_message' => $data['success'] ? null : ($data['message'] ?? 'Ошибка обработки заказа в 1С'),
        ]);

        return response()->json(['success' => true, 'order' => $order->fresh()]);
    }
}
