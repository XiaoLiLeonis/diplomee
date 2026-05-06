<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use InvalidArgumentException;

class CartService
{
    public function currentCart(): Cart
    {
        $query = Cart::query()->with('items.product.images');

        if (Auth::check()) {
            $cart = $query->firstOrCreate(['user_id' => Auth::id()], ['session_id' => Session::getId()]);
            $this->attachGuestCart($cart);
            return $cart->load('items.product.images');
        }

        return $query->firstOrCreate(['session_id' => Session::getId()], ['user_id' => null]);
    }

    public function add(Product $product, int $quantity = 1): CartItem
    {
        if (! $product->isAvailable()) {
            throw new InvalidArgumentException('Товар недоступен для заказа.');
        }

        $cart = $this->currentCart();
        $item = $cart->items()->firstOrNew(['product_id' => $product->id]);
        $item->quantity = min(($item->exists ? $item->quantity : 0) + $quantity, $product->stock_quantity);
        $item->save();

        return $item;
    }

    public function update(CartItem $item, int $quantity): void
    {
        $quantity = max(1, $quantity);
        $item->quantity = min($quantity, $item->product->stock_quantity);
        $item->save();
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(?Cart $cart = null): void
    {
        ($cart ?? $this->currentCart())->items()->delete();
    }

    private function attachGuestCart(Cart $userCart): void
    {
        $guestCart = Cart::where('session_id', Session::getId())->whereNull('user_id')->first();

        if (! $guestCart || $guestCart->id === $userCart->id) {
            return;
        }

        foreach ($guestCart->items as $guestItem) {
            $existing = $userCart->items()->firstOrNew(['product_id' => $guestItem->product_id]);
            $existing->quantity = min(($existing->exists ? $existing->quantity : 0) + $guestItem->quantity, $guestItem->product->stock_quantity);
            $existing->save();
        }

        $guestCart->items()->delete();
        $guestCart->delete();
    }
}
