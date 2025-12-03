<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Склад: ') . $warehouse->name }}
            </h2>
            <a href="{{ route('manager.warehouses.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                ← Назад к списку
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Информация о складе -->
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Информация о складе</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Название</p>
                                    <p class="font-medium">{{ $warehouse->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Адрес</p>
                                    <p class="font-medium">{{ $warehouse->city }}, {{ $warehouse->street }}, д. {{ $warehouse->house }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">Ингредиентов на складе</p>
                                    <p class="font-medium">{{ $warehouse->stockIngredients->count() }}</p>
                                </div>
                            </div>
                            <div class="mt-4">
                                <a href="{{ route('manager.warehouses.edit', $warehouse) }}" 
                                   style="display: inline-block; padding: 0.5rem 1rem; background-color: #4f46e5; color: #ffffff; border-radius: 0.5rem; font-weight: 500; text-decoration: none;">
                                    Редактировать склад
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Ингредиенты на складе и форма добавления -->
                <div class="lg:col-span-2">
                    <!-- Форма добавления ингредиента -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <h3 class="text-lg font-semibold mb-4">Добавить ингредиент на склад</h3>
                            <form method="POST" action="{{ route('manager.warehouses.addIngredient', $warehouse) }}" id="ingredientForm">
                                @csrf
                                
                                <!-- Основные поля формы -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <!-- Ингредиент -->
                                    <div>
                                        <x-input-label for="idIngredient" :value="__('Ингредиент')" />
                                        <select id="idIngredient" 
                                                name="idIngredient" 
                                                onchange="toggleIngredientType()"
                                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                            <option value="">Выберите ингредиент</option>
                                            @foreach($ingredients as $ingredient)
                                                <option value="{{ $ingredient->id }}">
                                                    {{ $ingredient->name }} ({{ $ingredient->unit->name ?? '' }})
                                                </option>
                                            @endforeach
                                            <option value="new">+ Добавить новый ингредиент</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('idIngredient')" class="mt-2" />
                                    </div>

                                    <!-- Единица измерения -->
                                    <div>
                                        <x-input-label for="unit_select" :value="__('Единица измерения')" />
                                        <select id="unit_select" 
                                                name="unit_select" 
                                                onchange="toggleUnitType()"
                                                class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                            <option value="">Выберите единицу измерения</option>
                                            @foreach($units as $unit)
                                                <option value="{{ $unit->id }}">
                                                    {{ $unit->name }} ({{ $unit->code }})
                                                </option>
                                            @endforeach
                                            <option value="new">+ Добавить новую единицу измерения</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('unit_id')" class="mt-2" />
                                    </div>

                                    <!-- Количество -->
                                    <div>
                                        <x-input-label for="quantity" :value="__('Количество')" />
                                        <x-text-input id="quantity" class="block mt-1 w-full" type="number" step="0.001" name="quantity" :value="old('quantity')" required />
                                        <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                                    </div>

                                    <!-- Срок годности -->
                                    <div>
                                        <x-input-label for="expiration_date" :value="__('Срок годности')" />
                                        <x-text-input id="expiration_date" class="block mt-1 w-full" type="date" name="expiration_date" :value="old('expiration_date')" />
                                        <x-input-error :messages="$errors->get('expiration_date')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Поле для нового ингредиента (появляется при выборе "Добавить новый ингредиент") -->
                                <div id="newIngredientField" class="hidden mb-4">
                                    <x-input-label for="ingredient_name" :value="__('Название нового ингредиента')" />
                                    <x-text-input id="ingredient_name" class="block mt-1 w-full" type="text" name="ingredient_name" :value="old('ingredient_name')" />
                                    <x-input-error :messages="$errors->get('ingredient_name')" class="mt-2" />
                                </div>

                                <!-- Поля для новой единицы измерения (появляются при выборе "Добавить новую единицу измерения") -->
                                <div id="newUnitFields" class="hidden grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                    <div>
                                        <x-input-label for="unit_name" :value="__('Название единицы измерения')" />
                                        <x-text-input id="unit_name" class="block mt-1 w-full" type="text" name="unit_name" :value="old('unit_name')" />
                                        <x-input-error :messages="$errors->get('unit_name')" class="mt-2" />
                                    </div>

                                    <div>
                                        <x-input-label for="unit_code" :value="__('Код единицы измерения')" />
                                        <x-text-input id="unit_code" class="block mt-1 w-full" type="text" name="unit_code" :value="old('unit_code')" />
                                        <x-input-error :messages="$errors->get('unit_code')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Скрытое поле для существующей единицы измерения -->
                                <input type="hidden" id="unit_id" name="unit_id" value="">

                                <div class="mt-4">
                                    <x-primary-button>
                                        {{ __('Добавить ингредиент') }}
                                    </x-primary-button>
                                </div>
                            </form>

                            <script>
                                function filterIngredients() {
                                    const searchInput = document.getElementById('ingredientSearch');
                                    const select = document.getElementById('idIngredient');
                                    const filter = searchInput.value.toLowerCase();
                                    const options = select.getElementsByTagName('option');
                                    
                                    for (let i = 0; i < options.length; i++) {
                                        const option = options[i];
                                        const text = option.textContent.toLowerCase();
                                        const dataName = option.getAttribute('data-name') || '';
                                        
                                        // Всегда показываем опцию "Добавить новый ингредиент"
                                        if (option.value === 'new' || option.value === '') {
                                            option.style.display = '';
                                            continue;
                                        }
                                        
                                        // Фильтруем по тексту опции или data-name
                                        if (text.includes(filter) || dataName.includes(filter)) {
                                            option.style.display = '';
                                        } else {
                                            option.style.display = 'none';
                                        }
                                    }
                                }

                                function toggleIngredientType() {
                                    const select = document.getElementById('idIngredient');
                                    const newField = document.getElementById('newIngredientField');
                                    const ingredientName = document.getElementById('ingredient_name');
                                    
                                    if (select.value === 'new') {
                                        newField.classList.remove('hidden');
                                        ingredientName.required = true;
                                        select.required = false;
                                    } else {
                                        newField.classList.add('hidden');
                                        ingredientName.required = false;
                                        select.required = true;
                                        // Сбрасываем поле нового ингредиента
                                        ingredientName.value = '';
                                    }
                                }

                                function toggleUnitType() {
                                    const select = document.getElementById('unit_select');
                                    const newFields = document.getElementById('newUnitFields');
                                    const unitId = document.getElementById('unit_id');
                                    const unitName = document.getElementById('unit_name');
                                    const unitCode = document.getElementById('unit_code');
                                    
                                    if (select.value === 'new') {
                                        newFields.classList.remove('hidden');
                                        unitId.value = '';
                                        unitName.required = true;
                                        unitCode.required = true;
                                    } else if (select.value) {
                                        newFields.classList.add('hidden');
                                        unitId.value = select.value;
                                        unitName.required = false;
                                        unitCode.required = false;
                                        unitName.value = '';
                                        unitCode.value = '';
                                    } else {
                                        newFields.classList.add('hidden');
                                        unitId.value = '';
                                        unitName.required = false;
                                        unitCode.required = false;
                                    }
                                }

                                // Инициализация при загрузке страницы
                                document.addEventListener('DOMContentLoaded', function() {
                                    toggleIngredientType();
                                    toggleUnitType();
                                });
                            </script>
                        </div>
                    </div>

                    <!-- Список ингредиентов на складе -->
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold">Ингредиенты на складе</h3>
                                @if(isset($stockIngredients) && $stockIngredients->count() > 0)
                                    <form method="GET" action="{{ route('manager.warehouses.show', $warehouse) }}" class="flex gap-2">
                                        <input type="text" 
                                               name="search_ingredient" 
                                               value="{{ request('search_ingredient') }}"
                                               placeholder="Поиск ингредиента..."
                                               class="w-64 rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                        <button type="submit" 
                                                style="background-color: #2563eb; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; border: none; cursor: pointer;">
                                            Поиск
                                        </button>
                                        @if(request('search_ingredient'))
                                            <a href="{{ route('manager.warehouses.show', $warehouse) }}" 
                                               style="background-color: #6b7280; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center;">
                                                Сбросить
                                            </a>
                                        @endif
                                    </form>
                                @endif
                            </div>
                            
                            @if(isset($stockIngredients) && $stockIngredients->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                        <thead class="bg-gray-50 dark:bg-gray-700">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                    Ингредиент
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                    Количество
                                                </th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                                    Срок годности
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                            @forelse($stockIngredients as $stock)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                        {{ $stock->ingredient->name }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                        {{ number_format($stock->quantity, 3, '.', ' ') }} {{ $stock->ingredient->unit->name ?? '' }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                                                        {{ $stock->expiration_date ? $stock->expiration_date->format('d.m.Y') : 'Не указан' }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                                        Ингредиенты не найдены
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <p class="text-gray-500 dark:text-gray-400 text-center py-8">На складе пока нет ингредиентов</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

