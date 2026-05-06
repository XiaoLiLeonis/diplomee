<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class AccountController extends Controller
{
    public function orders()
    {
        return view('account.orders', [
            'orders' => Auth::user()->orders()->with('items')->latest()->paginate(10),
        ]);
    }

    public function show(Order $order)
    {
        abort_if($order->user_id !== Auth::id(), 403);

        return view('account.show', [
            'order' => $order->load('items'),
        ]);
    }
}
