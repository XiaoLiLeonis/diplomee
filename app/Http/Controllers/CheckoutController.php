<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Services\CartService;
use App\Services\OrderService;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly OrderService $orderService,
    ) {
    }

    public function index()
    {
        $cart = $this->cartService->currentCart()->load('items.product.images');
        abort_if($cart->items->isEmpty(), 404, 'Корзина пуста.');

        return view('checkout.index', compact('cart'));
    }

    public function store(CheckoutRequest $request)
    {
        try {
            $order = $this->orderService->createFromCart($request->validated());
        } catch (Throwable $e) {
            return back()->withInput()->withErrors(['order' => $e->getMessage()]);
        }

        return redirect()->route('checkout.success', $order)->with('success', 'Заказ успешно оформлен.');
    }

    public function success(int $order)
    {
        return view('checkout.success', ['orderId' => $order]);
    }
}
