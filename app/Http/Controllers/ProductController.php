<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Lista los productos del vendedor autenticado.
     */
    public function index()
    {
        if (auth()->user()->role !== 'vendedor') {
            return redirect()
                ->route('dashboard')
                ->withErrors(['access' => 'Solo los vendedores pueden gestionar productos.']);
        }

        $products = Product::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * Muestra el formulario para crear un producto.
     */
    public function create()
    {
        if (auth()->user()->role !== 'vendedor') {
            return redirect()
                ->route('dashboard')
                ->withErrors(['access' => 'Solo los vendedores pueden publicar productos.']);
        }

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Guarda un nuevo producto.
     */
    public function store(Request $request)
    {
        if (auth()->user()->role !== 'vendedor') {
            return redirect()
                ->route('dashboard')
                ->withErrors(['access' => 'Solo los vendedores pueden publicar productos.']);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['activo', 'inactivo', 'agotado'])],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'category_id.required' => 'La categoría es obligatoria.',
            'category_id.exists' => 'La categoría seleccionada no es válida.',
            'name.required' => 'El nombre del producto es obligatorio.',
            'price.required' => 'El precio es obligatorio.',
            'price.numeric' => 'El precio debe ser un número válido.',
            'price.min' => 'El precio debe ser mayor a 0.',
            'stock.required' => 'El stock es obligatorio.',
            'stock.integer' => 'El stock debe ser un número entero.',
            'status.required' => 'El estado es obligatorio.',
            'image.required' => 'La imagen del producto es obligatoria.',
            'image.image' => 'El archivo debe ser una imagen.',
            'image.mimes' => 'La imagen debe ser JPG, JPEG, PNG o WEBP.',
            'image.max' => 'La imagen no debe pesar más de 2MB.',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = $this->saveImage($request);
        }

        Product::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name'], auth()->id()),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imageName,
            'status' => $validated['stock'] == 0 ? 'agotado' : $validated['status'],
            'is_featured' => false,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    /**
     * Muestra el detalle de un producto del vendedor.
     */
    public function show(Product $product)
    {
        $this->validateProductOwner($product);

        $product->load('category', 'user');

        return view('products.show', compact('product'));
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(Product $product)
    {
        $this->validateProductOwner($product);

        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Actualiza un producto existente.
     */
    public function update(Request $request, Product $product)
    {
        $this->validateProductOwner($product);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0.01'],
            'stock' => ['required', 'integer', 'min:0'],
            'status' => ['required', Rule::in(['activo', 'inactivo', 'agotado'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imageName = $product->image;

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $imageName = $this->saveImage($request);
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name'], auth()->id(), $product->id),
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'image' => $imageName,
            'status' => $validated['stock'] == 0 ? 'agotado' : $validated['status'],
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    /**
     * Elimina un producto.
     */
    public function destroy(Product $product)
    {
        $this->validateProductOwner($product);

        $this->deleteImage($product->image);

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Producto eliminado correctamente.');
    }

    /**
     * Valida que el producto pertenezca al vendedor autenticado.
     */
    private function validateProductOwner(Product $product): void
    {
        if (auth()->user()->role !== 'vendedor' || $product->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para acceder a este producto.');
        }
    }

    /**
     * Guarda la imagen en public/uploads/products.
     */
    private function saveImage(Request $request): string
    {
        $file = $request->file('image');

        $imageName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();

        $file->move(public_path('uploads/products'), $imageName);

        return $imageName;
    }

    /**
     * Elimina imagen anterior si existe.
     */
    private function deleteImage(?string $imageName): void
    {
        if (!$imageName) {
            return;
        }

        $path = public_path('uploads/products/' . $imageName);

        if (File::exists($path)) {
            File::delete($path);
        }
    }

    /**
     * Genera slug único por vendedor.
     */
    private function generateUniqueSlug(string $name, int $userId, ?int $ignoreProductId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::where('user_id', $userId)
                ->where('slug', $slug)
                ->when($ignoreProductId, function ($query) use ($ignoreProductId) {
                    $query->where('id', '!=', $ignoreProductId);
                })
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}