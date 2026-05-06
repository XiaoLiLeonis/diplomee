<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartService $cartService)
    {
    }

    public function index()
    {
        return view('cart.index', [
            'cart' => $this->cartService->currentCart()->load('items.product.images'),
        ]);
    }

    public function add(Request $request, Product $product)
    {
        $data = $request->validate(['quantity' => ['nullable', 'integer', 'min:1']]);
        $this->cartService->add($product, $data['quantity'] ?? 1);

        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function update(Request $request, CartItem $item)
    {
        $data = $request->validate(['quantity' => ['required', 'integer', 'min:1']]);
        $this->cartService->update($item->load('product'), $data['quantity']);

        return back()->with('success', 'Количество обновлено.');
    }

    public function remove(CartItem $item)
    {
        $this->cartService->remove($item);

        return back()->with('success', 'Позиция удалена из корзины.');
    }

    public function clear()
    {
        $this->cartService->clear();

        return back()->with('success', 'Корзина очищена.');
    }
}
