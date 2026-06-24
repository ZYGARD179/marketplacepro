<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Commission;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Panel principal del usuario autenticado.
     */
    public function index()
    {
        $user = auth()->user();

        // Datos generales del comprador
        $cartProducts = CartItem::where('user_id', $user->id)->count();

        $cartUnits = CartItem::where('user_id', $user->id)
            ->sum('quantity');

        $purchasesCount = Order::where('buyer_id', $user->id)
            ->count();

        $purchasesTotal = Order::where('buyer_id', $user->id)
            ->sum('total');

        // Datos del vendedor
        $sellerStats = [
            'products_count' => 0,
            'active_products' => 0,
            'sales_count' => 0,
            'sales_total' => 0,
            'commission_total' => 0,
        ];

        if (in_array($user->role, ['vendedor', 'admin'])) {
            $sellerStats = [
                'products_count' => Product::where('user_id', $user->id)->count(),

                'active_products' => Product::where('user_id', $user->id)
                    ->where('status', 'activo')
                    ->count(),

                'sales_count' => Order::whereHas('items', function ($query) use ($user) {
                    $query->where('seller_id', $user->id);
                })->count(),

                'sales_total' => OrderItem::where('seller_id', $user->id)
                    ->sum('subtotal'),

                'commission_total' => Commission::where('seller_id', $user->id)
                    ->sum('amount'),
            ];
        }

        // Datos generales para administrador
        $adminStats = [
            'users_count' => 0,
            'products_count' => 0,
            'orders_count' => 0,
            'commission_total' => 0,
        ];

        if ($user->role === 'admin') {
            $adminStats = [
                'users_count' => User::count(),
                'products_count' => Product::count(),
                'orders_count' => Order::count(),
                'commission_total' => Commission::sum('amount'),
            ];
        }

        return view('dashboard.index', compact(
            'user',
            'cartProducts',
            'cartUnits',
            'purchasesCount',
            'purchasesTotal',
            'sellerStats',
            'adminStats'
        ));
    }
}