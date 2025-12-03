<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Управление новинками
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Сообщения -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <!-- Информация -->
            <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-blue-800 dark:text-blue-200">
                            Информация о новинках
                        </h3>
                        <div class="mt-2 text-sm text-blue-700 dark:text-blue-300">
                            <p>• Если товары не выбраны, на главной странице автоматически отображаются 6 последних добавленных товаров</p>
                            <p>• Вы можете выбрать до 6 товаров вручную</p>
                            <p>• Порядок товаров можно изменить перетаскиванием</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Выбранные новинки -->
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                            Выбранные новинки ({{ $featuredProducts->count() }}/6)
                        </h3>
                        @if($featuredProducts->count() > 0)
                            <form method="POST" action="{{ route('admin.featured.reset') }}" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                                        onclick="return confirm('Вы уверены? Будут показываться последние 6 добавленных товаров.')">
                                    Сбросить выбор
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($featuredProducts->count() > 0)
                        <div id="featured-products" class="space-y-4">
                            @foreach($featuredProducts as $product)
                                <div class="flex items-center gap-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg" data-id="{{ $product->id }}">
                                    <!-- Иконка для перетаскивания -->
                                    <div class="cursor-move text-gray-400 hover:text-gray-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                                        </svg>
                                    </div>

                                    <!-- Изображение -->
                                    <div class="w-16 h-16 flex-shrink-0 bg-gray-200 dark:bg-gray-600 rounded-lg overflow-hidden">
                                        @php
                                            $image = $product->images->where('is_primary', 1)->first() ?? $product->images->first();
                                        @endphp
                                        @if($image)
                                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name_product }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Информация -->
                                    <div class="flex-1">
                                        <h4 class="font-medium text-gray-900 dark:text-gray-100">{{ $product->name_product }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ number_format($product->price, 0, '.', ' ') }} ₽</p>
                                    </div>

                                    <!-- Кнопка удаления -->
                                    <form method="POST" action="{{ route('admin.featured.remove') }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600 dark:text-gray-400 text-center py-8">
                            Товары не выбраны. На главной странице отображаются последние 6 добавленных товаров.
                        </p>
                    @endif
                </div>
            </div>

            <!-- Доступные товары -->
            @if($featuredProducts->count() < 6)
            <div class="bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                        Добавить товар в новинки
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($allProducts as $product)
                            @if(!$featuredProducts->contains('id', $product->id))
                            <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                                <!-- Изображение -->
                                <div class="w-12 h-12 flex-shrink-0 bg-gray-200 dark:bg-gray-600 rounded overflow-hidden">
                                    @php
                                        $image = $product->images->where('is_primary', 1)->first() ?? $product->images->first();
                                    @endphp
                                    @if($image)
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name_product }}" class="w-full h-full object-cover">
                                    @endif
                                </div>

                                <!-- Информация -->
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-medium text-sm text-gray-900 dark:text-gray-100 truncate">{{ $product->name_product }}</h4>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ number_format($product->price, 0, '.', ' ') }} ₽</p>
                                </div>

                                <!-- Кнопка добавления -->
                                <form method="POST" action="{{ route('admin.featured.add') }}" class="inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <button type="submit" class="text-green-600 hover:text-green-800 dark:text-green-400 dark:hover:text-green-300">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Sortable.js для перетаскивания -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const featuredList = document.getElementById('featured-products');
            
            if (featuredList) {
                new Sortable(featuredList, {
                    animation: 150,
                    handle: '.cursor-move',
                    onEnd: function(evt) {
                        // Собираем новый порядок ID
                        const order = Array.from(featuredList.children).map(item => item.dataset.id);
                        
                        // Отправляем на сервер
                        fetch('{{ route('admin.featured.reorder') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({ order: order })
                        });
                    }
                });
            }
        });
    </script>
</x-app-layout>

