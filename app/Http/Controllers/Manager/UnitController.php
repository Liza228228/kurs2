<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UnitController extends Controller
{
    /**
     * Display a listing of the units.
     */
    public function index(Request $request): View
    {
        $query = Unit::query();

        // Поиск
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $units = $query->orderBy('name')->paginate(15)->withQueryString();
        
        return view('manager.units.index', compact('units'));
    }

    /**
     * Store a newly created unit in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:45'],
            'code' => ['required', 'string', 'max:45', 'unique:units,code'],
        ]);

        Unit::create([
            'name' => $request->name,
            'code' => $request->code,
        ]);

        return redirect()->back()
            ->with('success', 'Единица измерения успешно создана.');
    }

    /**
     * Remove the specified unit from storage.
     */
    public function destroy(Unit $unit): RedirectResponse
    {
        $unit->delete();

        return redirect()->route('manager.units.index')
            ->with('success', 'Единица измерения успешно удалена.');
    }
}










