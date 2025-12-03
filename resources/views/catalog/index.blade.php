<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            {{ isset($category) ? $category->name_category : __('Каталог продукции') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(isset($category))
                <!-- Режим отображения конкретной категории -->
                <div class="mb-6">
                    <a href="{{ route('catalog.index') }}" 
                       class="inline-flex items-center text-sm font-semibold text-rose-600 hover:text-rose-800 mb-2 px-4 py-2 rounded-lg hover:bg-rose-50 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Назад к категориям
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                    <div class="p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @forelse ($products as $product)
                                <div class="bg-gradient-to-br from-rose-50 to-pink-50 border-2 border-rose-200 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col">
                                    <div class="relative w-full bg-gradient-to-br from-peach-100 to-rose-100 flex items-center justify-center border-b-2 border-rose-200" style="height: 200px;">
                                        @php
                                            $allImages = $product->images;
                                            $primaryImage = $allImages->where('is_primary', 1)->first() ?? $allImages->first();
                                        @endphp
                                        @if($primaryImage)
                                            <a href="{{ route('catalog.show', $product) }}" class="flex items-center justify-center w-full h-full">
                                                <img src="{{ asset($primaryImage->path) }}" 
                                                     alt="{{ $product->name_product }}" 
                                                     style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
                                            </a>
                                        @else
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    
                                    <div class="p-5 flex flex-col flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-rose-600 transition-colors">
                                            {{ $product->name_product }}
                                        </h3>
                                        
                                        <div class="flex gap-2 mt-auto pt-4 border-t-2 border-rose-200">
                                            <a href="{{ route('catalog.show', $product) }}" 
                                               class="flex-1 bg-white border-2 border-rose-300 text-rose-700 px-4 py-2.5 rounded-xl text-sm font-bold text-center hover:bg-rose-50 hover:border-rose-400 transition-all shadow-sm hover:shadow-md">
                                                Подробнее
                                            </a>
                                            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" 
                                                        class="w-full bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                                    Купить
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12">
                                    <div class="mb-4">
                                        <svg class="mx-auto w-16 h-16 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                        </svg>
                                    </div>
                                    <p class="text-rose-700 text-xl font-semibold">Продукты не найдены</p>
                                </div>
                            @endforelse
                        </div>

                        @if(isset($products) && $products->hasPages())
                            <div class="mt-6">
                                {{ $products->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Режим отображения всех категорий -->
            @if(session('success'))
                <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-400 text-green-800 px-6 py-4 rounded-xl shadow-lg" role="alert">
                    <span class="block sm:inline font-semibold">✓ {{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border-2 border-red-400 text-red-800 px-6 py-4 rounded-xl shadow-lg" role="alert">
                    <span class="block sm:inline font-semibold">⚠ {{ session('error') }}</span>
                </div>
            @endif

            <div class="space-y-8">
                @forelse ($categories as $category)
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                        <!-- Заголовок категории -->
                        <div class="p-6 bg-gradient-to-r from-rose-100 to-pink-100 border-b-2 border-rose-200">
                            <h3 class="text-2xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                {{ $category->name_category }}
                            </h3>
                            <p class="text-sm text-rose-700 font-medium mt-2">
                                {{ $category->products_count }} {{ $category->products_count == 1 ? 'продукт' : ($category->products_count < 5 ? 'продукта' : 'продуктов') }}
                            </p>
                        </div>

                        <!-- Продукты категории -->
                        @if($category->products->count() > 0)
                            <div class="p-6">
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                    @foreach($category->products as $product)
                                        <div class="bg-gradient-to-br from-rose-50 to-pink-50 border-2 border-rose-200 rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col">
                                            <!-- Изображение продукта сверху -->
                                            <div class="relative w-full bg-gradient-to-br from-peach-100 to-rose-100 flex items-center justify-center border-b-2 border-rose-200" style="height: 200px;">
                                                @php
                                                    $allImages = $product->images;
                                                    $primaryImage = $allImages->where('is_primary', 1)->first() ?? $allImages->first();
                                                @endphp
                                                @if($primaryImage)
                                                    <a href="{{ route('catalog.show', $product) }}" class="flex items-center justify-center w-full h-full">
                                                        <img src="{{ asset($primaryImage->path) }}" 
                                                             alt="{{ $product->name_product }}" 
                                                             style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain;">
                                                    </a>
                                                @else
                                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                    </svg>
                                                @endif
                                            </div>
                                            
                                            <!-- Информация о продукте снизу -->
                                            <div class="p-5 flex flex-col flex-1">
                                                <h3 class="text-lg font-bold text-gray-900 mb-3 line-clamp-2 hover:text-rose-600 transition-colors">
                                                    {{ $product->name_product }}
                                                </h3>
                                                
                                                <!-- Кнопки действий -->
                                                <div class="flex gap-2 mt-auto pt-4 border-t-2 border-rose-200">
                                                    <a href="{{ route('catalog.show', $product) }}" 
                                                       class="flex-1 bg-white border-2 border-rose-300 text-rose-700 px-4 py-2.5 rounded-xl text-sm font-bold text-center hover:bg-rose-50 hover:border-rose-400 transition-all shadow-sm hover:shadow-md">
                                                        Подробнее
                                                    </a>
                                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex-1">
                                                        @csrf
                                                        <input type="hidden" name="quantity" value="1">
                                                        <button type="submit" 
                                                                class="w-full bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white px-4 py-2.5 rounded-xl text-sm font-bold shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                                            Купить
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="p-8 text-center">
                                <svg class="mx-auto w-12 h-12 text-rose-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                                </svg>
                                <p class="text-rose-700 font-semibold">Продукты в этой категории отсутствуют</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                        <div class="p-12 text-center">
                            <svg class="mx-auto w-16 h-16 text-rose-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                            <p class="text-rose-700 text-xl font-semibold">Категории не найдены</p>
                        </div>
                    </div>
                @endforelse
            </div>
            @endif
        </div>
    </div>
</x-app-layout>