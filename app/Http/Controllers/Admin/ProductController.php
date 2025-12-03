<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\Ingredient;
use App\Models\Recept;
use App\Models\StockIngredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ProductController extends Controller
{
    /**
     * Display a listing of the products.
     */
    public function index(Request $request): View
    {
        $query = Product::with(['category', 'images']);

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name_product', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Фильтр по категории
        if ($request->filled('category_id')) {
            $query->where('idCategory', $request->category_id);
        }

        // Фильтр по доступности
        if ($request->filled('available')) {
            $query->where('available', $request->available === '1');
        }

        $products = $query->orderBy('created_at', 'desc')->paginate(12)->withQueryString();
        $categories = Category::where('available', true)->orderBy('name_category')->get();
        
        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create(): View
    {
        $categories = Category::where('available', true)->orderBy('name_category')->get();
        $ingredients = Ingredient::with('unit')->orderBy('name')->get();
        return view('admin.products.create', compact('categories', 'ingredients'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name_product' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
            'idCategory' => ['required', 'exists:categories,id'],
            'available' => ['boolean'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*.id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.quantity' => ['required', 'integer', 'min:1'],
        ], [
            'name_product.required' => 'Поле "Название товара" обязательно для заполнения.',
            'name_product.string' => 'Поле "Название товара" должно быть строкой.',
            'name_product.max' => 'Поле "Название товара" не должно превышать 100 символов.',
            'description.string' => 'Поле "Описание" должно быть строкой.',
            'weight.numeric' => 'Поле "Вес" должно быть числом.',
            'weight.min' => 'Вес не может быть отрицательным.',
            'weight.max' => 'Вес не должен превышать 999.99.',
            'price.required' => 'Поле "Цена" обязательно для заполнения.',
            'price.numeric' => 'Поле "Цена" должно быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
            'quantity.required' => 'Поле "Количество" обязательно для заполнения.',
            'quantity.integer' => 'Поле "Количество" должно быть целым числом.',
            'quantity.min' => 'Количество не может быть отрицательным.',
            'expiration_date.date' => 'Поле "Срок годности" должно быть датой.',
            'expiration_date.after_or_equal' => 'Срок годности не может быть меньше сегодняшней даты.',
            'idCategory.required' => 'Поле "Категория" обязательно для заполнения.',
            'idCategory.exists' => 'Выбранная категория не существует.',
            'images.required' => 'Необходимо загрузить хотя бы одно изображение.',
            'images.array' => 'Изображения должны быть в виде массива.',
            'images.min' => 'Необходимо загрузить хотя бы одно изображение.',
            'images.*.image' => 'Файл должен быть изображением.',
            'images.*.mimes' => 'Изображение должно быть в формате: jpeg, png, jpg или gif.',
            'images.*.max' => 'Размер изображения не должен превышать 2 МБ.',
            'ingredients.array' => 'Ингредиенты должны быть в виде массива.',
            'ingredients.*.id.required' => 'Необходимо указать ID ингредиента.',
            'ingredients.*.id.exists' => 'Выбранный ингредиент не существует.',
            'ingredients.*.quantity.required' => 'Необходимо указать количество ингредиента.',
            'ingredients.*.quantity.integer' => 'Количество ингредиента должно быть целым числом.',
            'ingredients.*.quantity.min' => 'Количество ингредиента должно быть не менее 1.',
        ]);

        $product = Product::create([
            'name_product' => $request->name_product,
            'description' => $request->description,
            'weight' => $request->weight,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'expiration_date' => $request->expiration_date,
            'idCategory' => $request->idCategory,
            'available' => $request->has('available') ? 1 : 0,
            'idIngredient' => null,
        ]);

        // Загрузка изображений
        if ($request->hasFile('images')) {
            $productFolder = 'image/product/' . $product->id;
            
            // Создаем папку для продукта, если её нет
            if (!file_exists(public_path($productFolder))) {
                mkdir(public_path($productFolder), 0755, true);
            }
            
            $primaryIndex = (int)($request->input('primary_image_index', 0));
            
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($productFolder), $filename);
                $path = $productFolder . '/' . $filename;
                
                ProductImage::create([
                    'path' => $path,
                    'is_primary' => $index === $primaryIndex ? 1 : 0,
                    'idProduct' => $product->id,
                ]);
            }
        }

        // Сохранение ингредиентов (рецепта)
        if ($request->filled('ingredients')) {
            foreach ($request->ingredients as $ingredientData) {
                if (!empty($ingredientData['id']) && !empty($ingredientData['quantity'])) {
                    Recept::create([
                        'idProduct' => $product->id,
                        'idIngredient' => $ingredientData['id'],
                        'quantity' => $ingredientData['quantity'],
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Продукт успешно создан.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::where('available', true)->orderBy('name_category')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $request->validate([
            'name_product' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'weight' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'expiration_date' => ['nullable', 'date', 'after_or_equal:today'],
            'idCategory' => ['required', 'exists:categories,id'],
            'available' => ['boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],
            'delete_images' => ['nullable', 'array'],
            'delete_images.*' => ['integer', 'exists:product_images,id'],
        ], [
            'name_product.required' => 'Поле "Название товара" обязательно для заполнения.',
            'name_product.string' => 'Поле "Название товара" должно быть строкой.',
            'name_product.max' => 'Поле "Название товара" не должно превышать 100 символов.',
            'description.string' => 'Поле "Описание" должно быть строкой.',
            'weight.numeric' => 'Поле "Вес" должно быть числом.',
            'weight.min' => 'Вес не может быть отрицательным.',
            'weight.max' => 'Вес не должен превышать 999.99.',
            'price.required' => 'Поле "Цена" обязательно для заполнения.',
            'price.numeric' => 'Поле "Цена" должно быть числом.',
            'price.min' => 'Цена не может быть отрицательной.',
            'quantity.required' => 'Поле "Количество" обязательно для заполнения.',
            'quantity.integer' => 'Поле "Количество" должно быть целым числом.',
            'quantity.min' => 'Количество не может быть отрицательным.',
            'expiration_date.date' => 'Поле "Срок годности" должно быть датой.',
            'expiration_date.after_or_equal' => 'Срок годности не может быть меньше сегодняшней даты.',
            'idCategory.required' => 'Поле "Категория" обязательно для заполнения.',
            'idCategory.exists' => 'Выбранная категория не существует.',
            'images.array' => 'Изображения должны быть в виде массива.',
            'images.*.image' => 'Файл должен быть изображением.',
            'images.*.mimes' => 'Изображение должно быть в формате: jpeg, png, jpg или gif.',
            'images.*.max' => 'Размер изображения не должен превышать 2 МБ.',
            'delete_images.array' => 'Изображения для удаления должны быть в виде массива.',
            'delete_images.*.integer' => 'ID изображения должно быть целым числом.',
            'delete_images.*.exists' => 'Выбранное изображение не существует.',
        ]);

        $oldQuantity = $product->quantity;
        $newQuantity = $request->quantity;
        $quantityDifference = $newQuantity - $oldQuantity;

        // Определяем доступность продукта
        $available = $request->has('available') ? 1 : 0;
        
        // Если количество стало 0, автоматически делаем недоступным
        if ($newQuantity == 0) {
            $available = 0;
        }

        // Если количество увеличилось, списываем ингредиенты со склада
        if ($quantityDifference > 0) {
            try {
                $this->deductIngredientsFromStock($product, $quantityDifference);
            } catch (\Exception $e) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['quantity' => $e->getMessage()]);
            }
        }

        $product->update([
            'name_product' => $request->name_product,
            'description' => $request->description,
            'weight' => $request->weight,
            'price' => $request->price,
            'quantity' => $newQuantity,
            'expiration_date' => $request->expiration_date,
            'idCategory' => $request->idCategory,
            'available' => $available,
        ]);

        // Удаление выбранных изображений
        if ($request->filled('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = ProductImage::find($imageId);
                if ($image) {
                    // Удаляем файл из public
                    $filePath = public_path($image->path);
                    if (file_exists($filePath)) {
                        unlink($filePath);
                    }
                    $image->delete();
                }
            }
        }

        // Загрузка новых изображений
        if ($request->hasFile('images')) {
            $productFolder = 'image/product/' . $product->id;
            
            // Создаем папку для продукта, если её нет
            if (!file_exists(public_path($productFolder))) {
                mkdir(public_path($productFolder), 0755, true);
            }
            
            $existingImagesCount = $product->images()->count();
            $hasPrimary = $product->images()->where('is_primary', 1)->count() > 0;
            $newPrimaryIndex = $request->filled('new_primary_image_index') ? (int)$request->input('new_primary_image_index') : null;
            
            foreach ($request->file('images') as $index => $image) {
                $filename = time() . '_' . ($existingImagesCount + $index) . '.' . $image->getClientOriginalExtension();
                $image->move(public_path($productFolder), $filename);
                $path = $productFolder . '/' . $filename;
                
                // Если нет главного фото среди существующих и это первое новое фото, или выбрано как главное
                $isPrimary = (!$hasPrimary && $index === 0) || ($newPrimaryIndex !== null && $index === $newPrimaryIndex);
                
                ProductImage::create([
                    'path' => $path,
                    'is_primary' => $isPrimary ? 1 : 0,
                    'idProduct' => $product->id,
                ]);
            }
        }

        // Установка основного изображения
        if ($request->filled('primary_image')) {
            ProductImage::where('idProduct', $product->id)->update(['is_primary' => 0]);
            ProductImage::where('id', $request->primary_image)
                ->where('idProduct', $product->id)
                ->update(['is_primary' => 1]);
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Продукт успешно обновлен.');
    }

    /**
     * Remove the specified product from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        // Удаление изображений
        foreach ($product->images as $image) {
            $filePath = public_path($image->path);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        // Удаление папки продукта, если она пуста
        $productFolder = public_path('image/product/' . $product->id);
        if (is_dir($productFolder)) {
            // Удаляем все файлы в папке
            $files = glob($productFolder . '/*');
            foreach ($files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }
            // Удаляем саму папку
            rmdir($productFolder);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Продукт успешно удален.');
    }

    /**
     * Списать ингредиенты со склада при увеличении количества продукции
     */
    private function deductIngredientsFromStock(Product $product, int $quantityToProduce): void
    {
        // Получаем все рецепты продукта
        $recepts = Recept::where('idProduct', $product->id)->get();

        if ($recepts->isEmpty()) {
            return; // Нет рецепта, нечего списывать
        }

        DB::beginTransaction();
        try {
            foreach ($recepts as $recept) {
                $ingredientId = $recept->idIngredient;
                $ingredientQuantityPerProduct = $recept->quantity;
                $totalNeeded = $ingredientQuantityPerProduct * $quantityToProduce;

                // Находим все склады с этим ингредиентом, отсортированные по количеству (больше сначала)
                $stocks = StockIngredient::where('idIngredient', $ingredientId)
                    ->where('quantity', '>', 0)
                    ->orderBy('quantity', 'desc')
                    ->get();

                $remainingNeeded = $totalNeeded;

                foreach ($stocks as $stock) {
                    if ($remainingNeeded <= 0) {
                        break;
                    }

                    $availableQuantity = $stock->quantity;
                    $toDeduct = min($remainingNeeded, $availableQuantity);

                    $stock->quantity -= $toDeduct;
                    if ($stock->quantity <= 0) {
                        $stock->quantity = 0;
                    }
                    $stock->save();

                    $remainingNeeded -= $toDeduct;
                }

                // Если не хватило ингредиентов на складах, выбрасываем исключение
                if ($remainingNeeded > 0) {
                    $ingredient = Ingredient::find($ingredientId);
                    throw new \Exception("Недостаточно ингредиента '{$ingredient->name}' на складах. Требуется: {$totalNeeded}, доступно: " . ($totalNeeded - $remainingNeeded));
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}

