<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Muestra el carrito del usuario autenticado.
     */
    public function index()
    {
        $cartItems = CartItem::with(['product.category', 'product.user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        return view('cart.index', compact('cartItems', 'subtotal'));
    }

    /**
     * Agrega un producto al carrito.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'product_id.required' => 'El producto es obligatorio.',
            'product_id.exists' => 'El producto seleccionado no existe.',
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad mínima es 1.',
        ]);

        $product = Product::with('user')->findOrFail($validated['product_id']);

        if ($product->status !== 'activo' || $product->stock <= 0) {
            return back()->withErrors([
                'cart' => 'Este producto no está disponible para compra.',
            ]);
        }

        if ($product->user_id === auth()->id()) {
            return back()->withErrors([
                'cart' => 'No puedes agregar al carrito un producto de tu propia tienda.',
            ]);
        }

        $cartItem = CartItem::firstOrNew([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
        ]);

        $currentQuantity = $cartItem->exists ? $cartItem->quantity : 0;
        $newQuantity = $currentQuantity + $validated['quantity'];

        if ($newQuantity > $product->stock) {
            return back()->withErrors([
                'cart' => 'No hay suficiente stock disponible para esa cantidad.',
            ]);
        }

        $cartItem->quantity = $newQuantity;
        $cartItem->save();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto agregado al carrito.');
    }

    /**
     * Actualiza la cantidad de un producto del carrito.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $this->validateCartOwner($cartItem);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'quantity.required' => 'La cantidad es obligatoria.',
            'quantity.integer' => 'La cantidad debe ser un número entero.',
            'quantity.min' => 'La cantidad mínima es 1.',
        ]);

        $product = $cartItem->product;

        if (!$product || $product->status !== 'activo') {
            return back()->withErrors([
                'cart' => 'Este producto ya no está disponible.',
            ]);
        }

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors([
                'cart' => 'La cantidad supera el stock disponible.',
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cantidad actualizada correctamente.');
    }

    /**
     * Elimina un producto del carrito.
     */
    public function destroy(CartItem $cartItem)
    {
        $this->validateCartOwner($cartItem);

        $cartItem->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Producto eliminado del carrito.');
    }

    /**
     * Vacía todo el carrito del usuario.
     */
    public function clear()
    {
        CartItem::where('user_id', auth()->id())->delete();

        return redirect()
            ->route('cart.index')
            ->with('success', 'Carrito vaciado correctamente.');
    }

    /**
     * Valida que el carrito pertenezca al usuario autenticado.
     */
    private function validateCartOwner(CartItem $cartItem): void
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para modificar este carrito.');
        }
    }
}