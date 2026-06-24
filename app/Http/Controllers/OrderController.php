<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Commission;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class OrderController extends Controller
{
    /**
     * Confirma la compra simulada desde el carrito.
     */
    public function checkout()
    {
        $cartItems = CartItem::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => 'No puedes confirmar una compra con el carrito vacío.']);
        }

        try {
            $order = DB::transaction(function () {
                $cartItems = CartItem::with('product')
                    ->where('user_id', auth()->id())
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \Exception('El carrito está vacío.');
                }

                $subtotal = 0;
                $commissionTotal = 0;
                $preparedItems = [];

                foreach ($cartItems as $cartItem) {
                    $product = Product::where('id', $cartItem->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$product) {
                        throw new \Exception('Uno de los productos ya no existe.');
                    }

                    if ($product->user_id === auth()->id()) {
                        throw new \Exception('No puedes comprar productos de tu propia tienda.');
                    }

                    if ($product->status !== 'activo' || $product->stock <= 0) {
                        throw new \Exception("El producto {$product->name} ya no está disponible.");
                    }

                    if ($cartItem->quantity > $product->stock) {
                        throw new \Exception("No hay suficiente stock para {$product->name}.");
                    }

                    $itemSubtotal = $product->price * $cartItem->quantity;
                    $itemCommission = $itemSubtotal * 0.05;

                    $subtotal += $itemSubtotal;
                    $commissionTotal += $itemCommission;

                    $preparedItems[] = [
                        'cart_item' => $cartItem,
                        'product' => $product,
                        'subtotal' => $itemSubtotal,
                        'commission' => $itemCommission,
                    ];
                }

                $order = Order::create([
                    'buyer_id' => auth()->id(),
                    'order_number' => $this->generateOrderNumber(),
                    'subtotal' => $subtotal,
                    'commission_total' => $commissionTotal,
                    'total' => $subtotal,
                    'status' => 'completada',
                    'payment_method' => 'registro_interno',
                ]);

                foreach ($preparedItems as $prepared) {
                    $product = $prepared['product'];
                    $cartItem = $prepared['cart_item'];

                    $orderItem = OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'seller_id' => $product->user_id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $prepared['subtotal'],
                    ]);

                    Commission::create([
                        'order_id' => $order->id,
                        'order_item_id' => $orderItem->id,
                        'seller_id' => $product->user_id,
                        'product_id' => $product->id,
                        'percentage' => 5.00,
                        'amount' => $prepared['commission'],
                        'status' => 'registrada',
                    ]);

                    $product->decrement('stock', $cartItem->quantity);
                    $product->refresh();

                    if ($product->stock <= 0) {
                        $product->update([
                            'status' => 'agotado',
                        ]);
                    }

                    $cartItem->delete();
                }

                return $order;
            });

            return redirect()
                ->route('orders.show', $order)
                ->with('success', 'Compra simulada confirmada correctamente.');
        } catch (Throwable $error) {
            return redirect()
                ->route('cart.index')
                ->withErrors(['cart' => $error->getMessage()]);
        }
    }

    /**
     * Historial de compras del usuario autenticado.
     */
    public function purchases()
    {
        $orders = Order::with('items')
            ->where('buyer_id', auth()->id())
            ->latest()
            ->simplePaginate(10);

        return view('orders.purchases', compact('orders'));
    }

    /**
     * Comprobante de compra para el comprador.
     */
    public function showPurchase(Order $order)
    {
        if ($order->buyer_id !== auth()->id()) {
            abort(403, 'No tienes permiso para ver esta compra.');
        }

        $order->load(['buyer', 'items.seller', 'items.product', 'commissions']);

        return view('orders.show', [
            'order' => $order,
            'mode' => 'purchase',
        ]);
    }

    /**
     * Historial de ventas del vendedor autenticado.
     */
    public function sales()
    {
        if (!in_array(auth()->user()->role, ['vendedor', 'admin'])) {
            return redirect()
                ->route('dashboard')
                ->withErrors(['access' => 'Solo los vendedores pueden revisar ventas.']);
        }

        $orders = Order::with([
                'buyer',
                'items' => function ($query) {
                    $query->where('seller_id', auth()->id());
                },
                'items.commission',
            ])
            ->whereHas('items', function ($query) {
                $query->where('seller_id', auth()->id());
            })
            ->latest()
            ->simplePaginate(10);

        return view('sales.index', compact('orders'));
    }

    /**
     * Detalle de venta para el vendedor.
     */
    public function showSale(Order $order)
    {
        $hasSale = $order->items()
            ->where('seller_id', auth()->id())
            ->exists();

        if (!$hasSale) {
            abort(403, 'No tienes permiso para ver esta venta.');
        }

        $order->load([
            'buyer',
            'items' => function ($query) {
                $query->where('seller_id', auth()->id());
            },
            'items.commission',
            'items.product',
        ]);

        return view('orders.show', [
            'order' => $order,
            'mode' => 'sale',
        ]);
    }

    /**
     * Genera un número único para la orden.
     */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}