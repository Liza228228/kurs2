<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    /**
     * Display the product catalog for regular users (categories with products).
     */
    public function index(): View
    {
        $categories = Category::where('available', true)
            ->with(['products' => function($query) {
                $query->where('available', true)
                      ->where('quantity', '>', 0)
                      ->with('images')
                      ->orderBy('created_at', 'desc')
                      ->limit(12);
            }])
            ->withCount(['products' => function($query) {
                $query->where('available', true)->where('quantity', '>', 0);
            }])
            ->having('products_count', '>', 0)
            ->orderBy('name_category')
            ->get();

        return view('catalog.index', compact('categories'));
    }

    /**
     * Display products of a specific category.
     */
    public function category(Request $request, Category $category): View
    {
        $query = Product::with(['category', 'images'])
            ->where('idCategory', $category->id)
            ->where('available', true)
            ->where('quantity', '>', 0);

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Сортировка
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        if ($sortBy === 'price') {
            $query->orderBy('price', $sortOrder);
        } elseif ($sortBy === 'name') {
            $query->orderBy('name_product', $sortOrder);
        } else {
            $query->orderBy('created_at', $sortOrder);
        }

        $products = $query->paginate(12)->withQueryString();
        
        return view('catalog.index', compact('products', 'category'));
    }

    /**
     * Display the specified product.
     */
    public function show(Request $request, Product $product): View
    {
        // Проверяем доступность продукта
        if (!$product->available || $product->quantity <= 0) {
            abort(404, 'Продукт недоступен');
        }

        $product->load(['category', 'images']);

        $allImages = $product->images;
        $primaryImage = null;

        if ($request->filled('image')) {
            $primaryImage = $allImages->firstWhere('id', (int) $request->query('image'));
        }

        if (!$primaryImage) {
            $primaryImage = $allImages->where('is_primary', 1)->first() ?? $allImages->first();
        }
        
        // Получаем похожие продукты из той же категории
        $relatedProducts = Product::with(['category', 'images'])
            ->where('idCategory', $product->idCategory)
            ->where('id', '!=', $product->id)
            ->where('available', true)
            ->where('quantity', '>', 0)
            ->limit(4)
            ->get();
        
        return view('catalog.show', compact('product', 'relatedProducts', 'primaryImage'));
    }
}

