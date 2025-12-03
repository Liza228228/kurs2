<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Управление продукцией') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <!-- Форма поиска и фильтрации -->
                    <form method="GET" action="{{ route('admin.products.index') }}" class="mb-6">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                            <!-- Поиск -->
                            <div class="md:col-span-2">
                                <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Поиск</label>
                                <input type="text" 
                                       id="search" 
                                       name="search" 
                                       value="{{ request('search') }}" 
                                       placeholder="Название, описание..."
                                       class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                            </div>

                            <!-- Фильтр по категории -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Категория</label>
                                <select id="category_id" 
                                        name="category_id" 
                                        class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                    <option value="">Все категории</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name_category }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Фильтр по доступности -->
                            <div>
                                <label for="available" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Доступность</label>
                                <select id="available" 
                                        name="available" 
                                        class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600">
                                    <option value="">Все</option>
                                    <option value="1" {{ request('available') == '1' ? 'selected' : '' }}>Доступен</option>
                                    <option value="0" {{ request('available') == '0' ? 'selected' : '' }}>Недоступен</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex gap-2">
                            <button type="submit" 
                                    style="background-color: #2563eb; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; border: none; cursor: pointer;">
                                Применить фильтры
                            </button>
                            <a href="{{ route('admin.products.index') }}" 
                               style="background-color: #6b7280; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-block;">
                                Сбросить
                            </a>
                        </div>
                    </form>

                    <div class="mb-6 flex justify-between items-center">
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            Найдено: {{ $products->total() }} продуктов
                        </div>
                        <a href="{{ route('admin.products.create') }}" style="background-color: #2563eb; color: #ffffff; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <svg style="width: 1.25rem; height: 1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Добавить продукт
                        </a>
                    </div>

                    <!-- Сетка продуктов -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse ($products as $product)
                            <div class="bg-white dark:bg-gray-700 border border-gray-200 dark:border-gray-600 rounded-lg overflow-hidden shadow-sm">
                                <!-- Изображения в одну строчку -->
                                <div class="p-3 bg-gray-200 dark:bg-gray-600">
                                    @php
                                        $allImages = $product->images;
                                    @endphp
                                    @if($allImages->count() > 0)
                                        <div class="product-images-container relative" data-product-id="{{ $product->id }}">
                                            <div class="flex flex-nowrap gap-2 overflow-x-auto pb-2" style="scrollbar-width: thin;">
                                                @foreach($allImages as $index => $img)
                                                    <div class="flex-shrink-0 relative">
                                                        <img src="{{ asset($img->path) }}" 
                                                             alt="{{ $product->name_product }}" 
                                                             class="w-20 h-20 object-cover rounded border-2 {{ $img->is_primary ? 'border-blue-500' : 'border-gray-300' }} cursor-pointer"
                                                             onclick="showFullImage({{ $product->id }}, {{ $index }})"
                                                             data-index="{{ $index }}">
                                                        @if($img->is_primary)
                                                            <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs px-1 rounded">
                                                                Главное
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                            
                                            @if($allImages->count() > 1)
                                                <!-- Стрелки навигации -->
                                                <button class="carousel-prev absolute left-0 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-1 rounded hover:bg-opacity-75 z-10" 
                                                        onclick="scrollImages({{ $product->id }}, -1)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                                    </svg>
                                                </button>
                                                <button class="carousel-next absolute right-0 top-1/2 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-1 rounded hover:bg-opacity-75 z-10" 
                                                        onclick="scrollImages({{ $product->id }}, 1)">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                        
                                        <!-- Модальное окно для просмотра большого изображения -->
                                        <div id="imageModal-{{ $product->id }}" class="hidden fixed inset-0 bg-black bg-opacity-75 z-50 flex items-center justify-center" onclick="closeImageModal({{ $product->id }})">
                                            <div class="relative max-w-4xl max-h-full p-4" onclick="event.stopPropagation()">
                                                <button onclick="closeImageModal({{ $product->id }})" class="absolute top-2 right-2 text-white bg-black bg-opacity-50 rounded-full p-2 hover:bg-opacity-75">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                </button>
                                                <div class="relative">
                                                    @foreach($allImages as $index => $img)
                                                        <img src="{{ asset($img->path) }}" 
                                                             alt="{{ $product->name_product }}" 
                                                             class="max-w-full max-h-[90vh] object-contain {{ $index === 0 ? '' : 'hidden' }}"
                                                             id="modal-image-{{ $product->id }}-{{ $index }}">
                                                    @endforeach
                                                    @if($allImages->count() > 1)
                                                        <button class="absolute left-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 text-black p-2 rounded-full hover:bg-opacity-75" 
                                                                onclick="changeModalImage({{ $product->id }}, -1); event.stopPropagation();">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                                            </svg>
                                                        </button>
                                                        <button class="absolute right-4 top-1/2 transform -translate-y-1/2 bg-white bg-opacity-50 text-black p-2 rounded-full hover:bg-opacity-75" 
                                                                onclick="changeModalImage({{ $product->id }}, 1); event.stopPropagation();">
                                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                            </svg>
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="flex items-center justify-center h-20">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Информация -->
                                <div class="p-4">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                                        {{ $product->name_product }}
                                    </h3>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                                        Категория: {{ $product->category->name_category ?? 'Не указана' }}
                                    </p>
                                    <p class="text-lg font-bold text-gray-900 dark:text-gray-100 mb-2">
                                        {{ number_format($product->price, 2, '.', ' ') }} ₽
                                    </p>
                                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">
                                        Количество: {{ $product->quantity }}
                                    </p>
                                    
                                    <!-- Статус -->
                                    <div class="mb-3">
                                        @if ($product->available)
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                Доступен
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200">
                                                Недоступен
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Действия -->
                                    <div class="flex gap-2 mt-3">
                                        <a href="{{ route('admin.products.edit', $product) }}" 
                                           style="flex: 1; text-align: center; padding: 0.5rem 0.75rem; background-color: #4f46e5; color: #ffffff; font-size: 0.875rem; font-weight: 500; border-radius: 0.375rem; text-decoration: none; display: block;">
                                            Редактировать
                                        </a>
                                        <form action="{{ route('admin.products.destroy', $product) }}" 
                                              method="POST" 
                                              style="flex: 1;"
                                              onsubmit="return confirm('Вы уверены, что хотите удалить этот продукт?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    style="width: 100%; padding: 0.5rem 0.75rem; background-color: #dc2626; color: #ffffff; font-size: 0.875rem; font-weight: 500; border-radius: 0.375rem; border: none; cursor: pointer;">
                                                Удалить
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-full text-center py-12">
                                <p class="text-gray-500 dark:text-gray-400">Продукты не найдены</p>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-6">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const modalImageData = {};
        
        @foreach($products as $product)
            @if($product->images->count() > 0)
                modalImageData[{{ $product->id }}] = {
                    current: 0,
                    total: {{ $product->images->count() }}
                };
            @endif
        @endforeach

        function scrollImages(productId, direction) {
            const container = document.querySelector(`.product-images-container[data-product-id="${productId}"] .flex`);
            if (!container) return;
            
            const scrollAmount = 100; // ширина фото + gap
            container.scrollBy({
                left: direction * scrollAmount,
                behavior: 'smooth'
            });
        }

        function showFullImage(productId, index) {
            if (!modalImageData[productId]) return;
            
            modalImageData[productId].current = index;
            const modal = document.getElementById(`imageModal-${productId}`);
            if (modal) {
                modal.classList.remove('hidden');
                updateModalImage(productId);
            }
        }

        function closeImageModal(productId) {
            const modal = document.getElementById(`imageModal-${productId}`);
            if (modal) {
                modal.classList.add('hidden');
            }
        }

        function changeModalImage(productId, direction) {
            if (!modalImageData[productId]) return;
            
            const data = modalImageData[productId];
            data.current += direction;
            
            if (data.current < 0) data.current = data.total - 1;
            if (data.current >= data.total) data.current = 0;
            
            updateModalImage(productId);
        }

        function updateModalImage(productId) {
            if (!modalImageData[productId]) return;
            
            const data = modalImageData[productId];
            const total = data.total;
            const current = data.current;
            
            // Скрываем все изображения
            for (let i = 0; i < total; i++) {
                const img = document.getElementById(`modal-image-${productId}-${i}`);
                if (img) {
                    img.classList.toggle('hidden', i !== current);
                }
            }
        }

        // Закрытие модального окна по Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('[id^="imageModal-"]').forEach(modal => {
                    if (!modal.classList.contains('hidden')) {
                        const productId = modal.id.replace('imageModal-', '');
                        closeImageModal(productId);
                    }
                });
            }
        });
    </script>
</x-app-layout>

