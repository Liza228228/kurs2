<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            ➕ {{ __('Создание нового продукта') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-8 text-gray-900">
                    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Name Product -->
                        <div>
                            <x-input-label for="name_product" :value="__('Название продукта')" />
                            <x-text-input id="name_product" class="block mt-1 w-full" type="text" name="name_product" :value="old('name_product')" required autofocus />
                            <x-input-error :messages="$errors->get('name_product')" class="mt-2" />
                        </div>

                        <!-- Description -->
                        <div class="mt-4">
                            <x-input-label for="description" :value="__('Описание')" />
                            <textarea id="description" 
                                      name="description" 
                                      rows="4" 
                                      class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <!-- Weight -->
                            <div>
                                <x-input-label for="weight" :value="__('Вес (кг)')" />
                                <x-text-input id="weight" class="block mt-1 w-full" type="number" step="0.01" name="weight" :value="old('weight')" />
                                <x-input-error :messages="$errors->get('weight')" class="mt-2" />
                            </div>

                            <!-- Price -->
                            <div>
                                <x-input-label for="price" :value="__('Цена (₽)')" />
                                <x-text-input id="price" class="block mt-1 w-full" type="number" step="0.01" name="price" :value="old('price')" required />
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                            <!-- Quantity -->
                            <div>
                                <x-input-label for="quantity" :value="__('Количество')" />
                                <x-text-input id="quantity" class="block mt-1 w-full" type="number" name="quantity" :value="old('quantity')" required />
                                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                            </div>

                            <!-- Expiration Date -->
                            <div>
                                <x-input-label for="expiration_date" :value="__('Срок годности')" />
                                <x-text-input id="expiration_date" class="block mt-1 w-full" type="date" name="expiration_date" :value="old('expiration_date')" />
                                <x-input-error :messages="$errors->get('expiration_date')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="mt-4">
                            <x-input-label for="idCategory" :value="__('Категория')" />
                            <select id="idCategory" 
                                    name="idCategory" 
                                    class="block mt-1 w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600" 
                                    required>
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('idCategory') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name_category }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('idCategory')" class="mt-2" />
                        </div>

                        <!-- Images -->
                        <div class="mt-4">
                            <x-input-label for="images" :value="__('Изображения (можно выбрать несколько)')" />
                            <input id="images" 
                                   type="file" 
                                   name="images[]" 
                                   multiple 
                                   accept="image/*"
                                   class="block mt-1 w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 dark:file:bg-blue-900 dark:file:text-blue-300" 
                                   required 
                                   onchange="previewImages(this)" />
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Выберите изображения и нажмите кнопку "Сделать главным" для выбора главного фото.</p>
                            <x-input-error :messages="$errors->get('images')" class="mt-2" />
                            <x-input-error :messages="$errors->get('images.*')" class="mt-2" />
                            
                            <!-- Preview Images -->
                            <div id="imagePreview" class="mt-4 flex flex-nowrap gap-3 overflow-x-auto pb-2"></div>
                            <input type="hidden" id="primary_image_index" name="primary_image_index" value="0">
                        </div>

                        <script>
                            function previewImages(input) {
                                const preview = document.getElementById('imagePreview');
                                preview.innerHTML = '';
                                
                                if (input.files && input.files.length > 0) {
                                    Array.from(input.files).forEach((file, index) => {
                                        const reader = new FileReader();
                                        reader.onload = function(e) {
                                            const div = document.createElement('div');
                                            div.className = 'relative flex-shrink-0';
                                            div.innerHTML = `
                                                <div class="relative">
                                                    <img src="${e.target.result}" 
                                                         alt="Preview" 
                                                         class="w-20 h-20 object-cover rounded border-2 border-gray-300"
                                                         id="preview-${index}">
                                                    <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs px-1 rounded hidden" id="primary-badge-${index}">
                                                        Главное
                                                    </div>
                                                </div>
                                                <button type="button" 
                                                        onclick="setPrimaryImage(${index})"
                                                        class="mt-1 w-full text-xs px-2 py-1 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded"
                                                        id="btn-${index}">
                                                    Сделать главным
                                                </button>
                                            `;
                                            preview.appendChild(div);
                                            
                                            if (index === 0) {
                                                setPrimaryImage(0);
                                            }
                                        };
                                        reader.readAsDataURL(file);
                                    });
                                }
                            }
                            
                            function setPrimaryImage(index) {
                                document.getElementById('primary_image_index').value = index;
                                // Убираем выделение со всех
                                const totalImages = document.querySelectorAll('#imagePreview img').length;
                                for (let i = 0; i < totalImages; i++) {
                                    const img = document.getElementById(`preview-${i}`);
                                    const badge = document.getElementById(`primary-badge-${i}`);
                                    const btn = document.getElementById(`btn-${i}`);
                                    
                                    if (img) {
                                        img.classList.remove('border-blue-500');
                                        img.classList.add('border-gray-300');
                                    }
                                    if (badge) {
                                        badge.classList.add('hidden');
                                    }
                                    if (btn) {
                                        btn.textContent = 'Сделать главным';
                                        btn.classList.remove('bg-blue-500', 'text-white');
                                        btn.classList.add('bg-gray-200', 'hover:bg-gray-300', 'dark:bg-gray-700', 'dark:hover:bg-gray-600', 'text-gray-700', 'dark:text-gray-300');
                                    }
                                }
                                // Выделяем выбранное
                                const selectedImg = document.getElementById(`preview-${index}`);
                                const selectedBadge = document.getElementById(`primary-badge-${index}`);
                                const selectedBtn = document.getElementById(`btn-${index}`);
                                
                                if (selectedImg) {
                                    selectedImg.classList.remove('border-gray-300');
                                    selectedImg.classList.add('border-blue-500');
                                }
                                if (selectedBadge) {
                                    selectedBadge.classList.remove('hidden');
                                }
                                if (selectedBtn) {
                                    selectedBtn.textContent = 'Главное';
                                    selectedBtn.classList.remove('bg-gray-200', 'hover:bg-gray-300', 'dark:bg-gray-700', 'dark:hover:bg-gray-600', 'text-gray-700', 'dark:text-gray-300');
                                    selectedBtn.classList.add('bg-blue-500', 'text-white');
                                }
                            }

                            // Управление ингредиентами
                            let ingredientRowCount = 0;

                            function addIngredientRow(ingredientId = '', quantity = '') {
                                const container = document.getElementById('ingredients-container');
                                const template = document.getElementById('ingredient-options-template');
                                const row = document.createElement('div');
                                row.className = 'flex gap-3 items-end';
                                row.id = `ingredient-row-${ingredientRowCount}`;
                                
                                // Создаем селект
                                const selectDiv = document.createElement('div');
                                selectDiv.className = 'flex-1';
                                
                                const selectLabel = document.createElement('label');
                                selectLabel.className = 'block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1';
                                selectLabel.textContent = 'Ингредиент';
                                
                                const select = document.createElement('select');
                                select.name = `ingredients[${ingredientRowCount}][id]`;
                                select.className = 'block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600';
                                select.required = true;
                                
                                // Клонируем опции из шаблона
                                const optionsClone = template.content.cloneNode(true);
                                select.appendChild(optionsClone);
                                
                                // Устанавливаем выбранное значение, если указано
                                if (ingredientId) {
                                    select.value = ingredientId;
                                }
                                
                                selectDiv.appendChild(selectLabel);
                                selectDiv.appendChild(select);
                                
                                // Создаем поле количества
                                const quantityDiv = document.createElement('div');
                                quantityDiv.className = 'w-32';
                                
                                const quantityLabel = document.createElement('label');
                                quantityLabel.className = 'block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1';
                                quantityLabel.textContent = 'Количество';
                                
                                const quantityInput = document.createElement('input');
                                quantityInput.type = 'number';
                                quantityInput.name = `ingredients[${ingredientRowCount}][quantity]`;
                                quantityInput.value = quantity;
                                quantityInput.min = 1;
                                quantityInput.step = 1;
                                quantityInput.className = 'block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600';
                                quantityInput.required = true;
                                
                                quantityDiv.appendChild(quantityLabel);
                                quantityDiv.appendChild(quantityInput);
                                
                                // Создаем кнопку удаления
                                const deleteBtn = document.createElement('button');
                                deleteBtn.type = 'button';
                                deleteBtn.onclick = function() { removeIngredientRow(ingredientRowCount); };
                                deleteBtn.className = 'px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md text-sm transition-colors';
                                deleteBtn.textContent = 'Удалить';
                                
                                row.appendChild(selectDiv);
                                row.appendChild(quantityDiv);
                                row.appendChild(deleteBtn);
                                
                                container.appendChild(row);
                                ingredientRowCount++;
                            }

                            function removeIngredientRow(rowId) {
                                const row = document.getElementById(`ingredient-row-${rowId}`);
                                if (row) {
                                    row.remove();
                                }
                            }

                            // Добавляем первую строку при загрузке страницы
                            document.addEventListener('DOMContentLoaded', function() {
                                addIngredientRow();
                            });
                        </script>

                        <!-- Ingredients -->
                        <div class="mt-4">
                            <x-input-label :value="__('Ингредиенты')" />
                            <div id="ingredients-container" class="space-y-3 mt-2">
                                <!-- Будет заполнено через JavaScript -->
                            </div>
                            <button type="button" 
                                    onclick="addIngredientRow()" 
                                    class="mt-2 px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md text-sm transition-colors">
                                + Добавить ингредиент
                            </button>
                            <x-input-error :messages="$errors->get('ingredients')" class="mt-2" />
                            <x-input-error :messages="$errors->get('ingredients.*')" class="mt-2" />
                            
                            <!-- Скрытый шаблон для опций ингредиентов -->
                            <template id="ingredient-options-template">
                                <option value="">Выберите ингредиент</option>
                                @foreach($ingredients as $ingredient)
                                    <option value="{{ $ingredient->id }}">
                                        {{ $ingredient->name }}@if($ingredient->unit) ({{ $ingredient->unit->code }})@endif
                                    </option>
                                @endforeach
                            </template>
                        </div>

                        <!-- Available -->
                        <div class="mt-4">
                            <label class="inline-flex items-center">
                                <input type="checkbox" name="available" value="1" checked class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800">
                                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Доступен') }}</span>
                            </label>
                            <x-input-error :messages="$errors->get('available')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-6 mt-8 pt-6 border-t-2 border-rose-200">
                            <a href="{{ route('admin.products.index') }}" 
                               class="px-8 py-3 border-2 border-rose-300 text-gray-700 rounded-xl font-bold hover:bg-rose-50 transition-all shadow-md hover:shadow-lg">
                                ← {{ __('Отмена') }}
                            </a>
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                ✓ {{ __('Создать продукт') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

