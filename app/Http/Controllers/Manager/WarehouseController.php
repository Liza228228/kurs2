<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Warehouse;
use App\Models\Ingredient;
use App\Models\StockIngredient;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the warehouses.
     */
    public function index(Request $request): View
    {
        $query = Warehouse::withCount('stockIngredients');

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('street', 'like', "%{$search}%");
            });
        }

        $warehouses = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        
        return view('manager.warehouses.index', compact('warehouses'));
    }

    /**
     * Show the form for creating a new warehouse.
     */
    public function create(): View
    {
        return view('manager.warehouses.create');
    }

    /**
     * Store a newly created warehouse in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:100'],
            'house' => ['required', 'string', 'max:100'],
        ]);

        Warehouse::create([
            'name' => $request->name,
            'city' => $request->city,
            'street' => $request->street,
            'house' => $request->house,
        ]);

        return redirect()->route('manager.warehouses.index')
            ->with('success', 'Склад успешно создан.');
    }

    /**
     * Display the specified warehouse.
     */
    public function show(Request $request, Warehouse $warehouse): View
    {
        $warehouse->load(['stockIngredients.ingredient.unit']);
        $ingredients = Ingredient::with('unit')->orderBy('name')->get();
        $units = Unit::orderBy('name')->get();
        
        // Фильтрация ингредиентов на складе по поисковому запросу
        $stockIngredients = $warehouse->stockIngredients;
        if ($request->filled('search_ingredient')) {
            $search = mb_strtolower(trim($request->search_ingredient));
            $stockIngredients = $stockIngredients->filter(function ($stock) use ($search) {
                $ingredientName = mb_strtolower($stock->ingredient->name ?? '');
                return mb_strpos($ingredientName, $search) !== false;
            });
        }
        
        return view('manager.warehouses.show', compact('warehouse', 'ingredients', 'units', 'stockIngredients'));
    }

    /**
     * Show the form for editing the specified warehouse.
     */
    public function edit(Warehouse $warehouse): View
    {
        return view('manager.warehouses.edit', compact('warehouse'));
    }

    /**
     * Update the specified warehouse in storage.
     */
    public function update(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'street' => ['required', 'string', 'max:100'],
            'house' => ['required', 'string', 'max:100'],
        ]);

        $warehouse->update([
            'name' => $request->name,
            'city' => $request->city,
            'street' => $request->street,
            'house' => $request->house,
        ]);

        return redirect()->route('manager.warehouses.index')
            ->with('success', 'Склад успешно обновлен.');
    }

    /**
     * Remove the specified warehouse from storage.
     */
    public function destroy(Warehouse $warehouse): RedirectResponse
    {
        $warehouse->delete();

        return redirect()->route('manager.warehouses.index')
            ->with('success', 'Склад успешно удален.');
    }

    /**
     * Add ingredient to warehouse.
     */
    public function addIngredient(Request $request, Warehouse $warehouse): RedirectResponse
    {
        // Определяем, создается ли новый ингредиент
        $isNewIngredient = $request->idIngredient === 'new';
        
        $rules = [
            'quantity' => ['required', 'numeric', 'min:0'],
            'expiration_date' => ['nullable', 'date'],
        ];

        if ($isNewIngredient) {
            $rules['ingredient_name'] = ['required', 'string', 'max:100'];
            $rules['unit_id'] = ['required_without_all:unit_name,unit_code', 'nullable', 'exists:units,id'];
            $rules['unit_name'] = ['required_without:unit_id', 'nullable', 'string', 'max:45'];
            $rules['unit_code'] = ['required_without:unit_id', 'nullable', 'string', 'max:45', 'unique:units,code'];
        } else {
            $rules['idIngredient'] = ['required', 'exists:ingredients,id'];
        }

        $request->validate($rules, [
            'ingredient_name.required' => 'Необходимо указать название ингредиента.',
            'idIngredient.required' => 'Необходимо выбрать ингредиент.',
            'idIngredient.exists' => 'Выбранный ингредиент недействителен.',
            'unit_id.required_without_all' => 'Необходимо выбрать единицу измерения или создать новую.',
            'unit_name.required_without' => 'Необходимо указать название единицы измерения.',
            'unit_code.required_without' => 'Необходимо указать код единицы измерения.',
            'unit_code.unique' => 'Единица измерения с таким кодом уже существует.',
        ]);

        // Если указано название нового ингредиента, создаем его
        if ($isNewIngredient) {
            // Создаем единицу измерения, если указана новая
            $unitId = $request->unit_id;
            if ($request->filled('unit_name') && $request->filled('unit_code')) {
                $unit = Unit::create([
                    'name' => $request->unit_name,
                    'code' => $request->unit_code,
                ]);
                $unitId = $unit->id;
            }

            // Создаем новый ингредиент
            $ingredient = Ingredient::create([
                'name' => $request->ingredient_name,
                'description' => null,
                'quantity' => 0,
                'min_quantity' => 0,
                'expiration_date' => null,
                'idUnit' => $unitId,
            ]);
            $ingredientId = $ingredient->id;
        } else {
            $ingredientId = $request->idIngredient;
        }

        // Проверяем, есть ли уже этот ингредиент на складе
        $existingStock = StockIngredient::where('idWarehouse', $warehouse->id)
            ->where('idIngredient', $ingredientId)
            ->first();

        if ($existingStock) {
            // Обновляем количество
            $existingStock->update([
                'quantity' => $existingStock->quantity + $request->quantity,
                'expiration_date' => $request->expiration_date ?? $existingStock->expiration_date,
            ]);
        } else {
            // Создаем новую запись
            StockIngredient::create([
                'idWarehouse' => $warehouse->id,
                'idIngredient' => $ingredientId,
                'quantity' => $request->quantity,
                'expiration_date' => $request->expiration_date,
            ]);
        }

        return redirect()->route('manager.warehouses.show', $warehouse)
            ->with('success', 'Ингредиент успешно добавлен на склад.');
    }
}

