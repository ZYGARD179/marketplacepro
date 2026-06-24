<?php

namespace App\Http\Controllers;

use App\Models\Commission;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Panel administrativo general del sistema.
     */
    public function index()
    {
        if (auth()->user()->role !== 'admin') {
            return redirect()
                ->route('dashboard')
                ->withErrors(['access' => 'Solo los administradores pueden acceder a este panel.']);
        }

        $stats = [
            'users_count' => User::count(),

            'buyers_count' => User::where('role', 'comprador')
                ->count(),

            'sellers_count' => User::where('role', 'vendedor')
                ->count(),

            'products_count' => Product::count(),

            'active_products' => Product::where('status', 'activo')
                ->count(),

            'orders_count' => Order::count(),

            'sales_total' => Order::sum('total'),

            'commission_total' => Commission::sum('amount'),
        ];

        $latestUsers = User::latest()
            ->limit(6)
            ->get();

        $latestProducts = Product::with(['category', 'user'])
            ->latest()
            ->limit(6)
            ->get();

        $latestOrders = Order::with('buyer')
            ->latest()
            ->limit(6)
            ->get();

        $latestCommissions = Commission::with(['seller', 'product', 'order'])
            ->latest()
            ->limit(6)
            ->get();

        return view('admin.index', compact(
            'stats',
            'latestUsers',
            'latestProducts',
            'latestOrders',
            'latestCommissions'
        ));
    }
}