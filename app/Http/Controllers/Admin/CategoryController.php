<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoryController extends Controller
{
    /**
     * Display a listing of the categories.
     */
    public function index(Request $request): View
    {
        $query = Category::query();

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name_category', 'like', "%{$search}%");
        }

        // Фильтр по доступности
        if ($request->filled('available')) {
            $query->where('available', $request->available === '1');
        }

        $categories = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new category.
     */
    public function create(): View
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created category in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name_category' => ['required', 'string', 'max:100', 'unique:categories,name_category'],
            'available' => ['boolean'],
        ], [
            'name_category.required' => 'Поле "Название категории" обязательно для заполнения.',
            'name_category.string' => 'Поле "Название категории" должно быть строкой.',
            'name_category.max' => 'Поле "Название категории" не должно превышать 100 символов.',
            'name_category.unique' => 'Категория с таким названием уже существует.',
        ]);

        Category::create([
            'name_category' => $request->name_category,
            'available' => $request->has('available') ? 1 : 0,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Категория успешно создана.');
    }

    /**
     * Show the form for editing the specified category.
     */
    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified category in storage.
     */
    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->validate([
            'name_category' => ['required', 'string', 'max:100', 'unique:categories,name_category,'.$category->id],
            'available' => ['boolean'],
        ], [
            'name_category.required' => 'Поле "Название категории" обязательно для заполнения.',
            'name_category.string' => 'Поле "Название категории" должно быть строкой.',
            'name_category.max' => 'Поле "Название категории" не должно превышать 100 символов.',
            'name_category.unique' => 'Категория с таким названием уже существует.',
        ]);

        $category->update([
            'name_category' => $request->name_category,
            'available' => $request->has('available') ? 1 : 0,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Категория успешно обновлена.');
    }

    /**
     * Remove the specified category from storage.
     */
    public function destroy(Category $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Категория успешно удалена.');
    }
}










