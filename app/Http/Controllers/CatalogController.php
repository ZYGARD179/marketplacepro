<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Catálogo público con productos activos.
     */
    public function index(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $query = Product::with(['category', 'user'])
            ->where('status', 'activo')
            ->where('stock', '>', 0);

        if ($request->filled('buscar')) {
            $search = $request->buscar;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('categoria')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->categoria);
            });
        }

        if ($request->filled('precio')) {
            $query->where('price', '<=', $request->precio);
        }

        $products = $query
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', compact('products', 'categories'));
    }

    /**
     * Detalle público de un producto.
     */
    public function show(Product $product)
    {
        if ($product->status !== 'activo' || $product->stock <= 0) {
            abort(404);
        }

        $product->load(['category', 'user']);

        return view('catalog.show', compact('product'));
    }
}