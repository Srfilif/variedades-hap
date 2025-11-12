<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\ProductService;
use App\Models\Category;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService
    ) {
        $this->authorizeResource(Product::class, 'product');
    }

    public function index()
    {
        $products = Product::with(['primaryImage'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        return view('admin.products.index', compact('products'));
    }

public function create()
{
    $categories = Category::orderBy('name')->get();

    return view('admin.products.create', compact('categories'));
}

    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto creado exitosamente');
    }

    public function show(Product $product)
    {
        $product->load(['images', 'variations.values']);
        return view('admin.products.show', compact('product'));
    }

public function edit(Product $product)
{
    $categories = Category::orderBy('name')->get();

    return view('admin.products.edit', compact('product', 'categories'));
}

    public function update(UpdateProductRequest $request, Product $product)
    {
        $this->productService->updateProduct($product, $request->validated());
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto actualizado exitosamente');
    }

    public function destroy(Product $product)
    {
        $this->productService->deleteProduct($product);
        
        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Producto eliminado exitosamente');
    }
}