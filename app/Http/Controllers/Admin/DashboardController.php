<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\IntegrationLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'ordersCount' => Order::count(),
            'newOrdersCount' => Order::where('status', Order::STATUS_NEW)->count(),
            'productsCount' => Product::count(),
            'usersCount' => User::count(),
            'failedLogsCount' => IntegrationLog::where('status', 'failed')->count(),
            'latestOrders' => Order::latest()->limit(5)->get(),
        ]);
    }
}
