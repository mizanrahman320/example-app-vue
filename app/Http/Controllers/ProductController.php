<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    // List with search/sort/paginate
    public function index(Request $request)
    {
        $search = (string) $request->get('search', '');
        $sortBy = $request->get('sortBy', 'created_at');
        $sortDir = $request->get('sortDir', 'desc');

        $query = Product::query()
            ->when($search, function ($q) use ($search) {
                $q->where(function ($qq) use ($search) {
                    $qq->where('name', 'like', "%{$search}%")
                       ->orWhere('sku', 'like', "%{$search}%");
                });
            });

        // Whitelist sort columns
        $sortable = ['name','sku','price','stock','is_active','created_at'];
        if (! in_array($sortBy, $sortable, true)) $sortBy = 'created_at';
        $sortDir = $sortDir === 'asc' ? 'asc' : 'desc';

        $products = $query->orderBy($sortBy, $sortDir)
            ->paginate(10)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'sku' => $p->sku,
                'name' => $p->name,
                'price' => (float)$p->price,
                'stock' => $p->stock,
                'is_active' => $p->is_active,
                'created_at' => $p->created_at->format('Y-m-d H:i'),
            ]);

        return Inertia::render('products/index', [
            'items' => $products,
            'filters' => [
                'search' => $search,
                'sortBy' => $sortBy,
                'sortDir' => $sortDir,
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('products/create');
    }

    public function store(StoreProductRequest $request)
    {
        Product::create($request->validated());
        return redirect()->route('products.index')->with('success', 'Product created');
    }

    public function edit(Product $product)
    {
        return Inertia::render('products/edit', [
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $product->update($request->validated());
        return redirect()->route('products.index')->with('success', 'Product updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted');
    }
}
