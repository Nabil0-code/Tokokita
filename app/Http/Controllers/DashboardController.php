<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => Customer::count(),
            'totalRevenue' => Order::where('status', '!=', 'Dibatalkan')->sum('total_price'),
            'recentOrders' => Order::with(['product', 'customer'])->latest()->take(5)->get(),
        ]);
    }
}
