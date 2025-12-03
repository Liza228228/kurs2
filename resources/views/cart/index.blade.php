<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            🛒 Корзина
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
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

            @if($items->count() > 0)
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                    <div class="p-8">
                        <div class="space-y-6">
                            @foreach($items as $item)
                                <div class="bg-gradient-to-br from-rose-50 to-pink-50 border-2 border-rose-200 rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 flex p-5 hover:-translate-y-1">
                                    @php
                                        $product = $item->product;
                                        $primaryImage = $product->images->where('is_primary', 1)->first() ?? $product->images->first();
                                    @endphp
                                    
                                    <!-- Квадратное изображение товара слева -->
                                    <div class="relative w-28 h-28 flex-shrink-0 bg-white flex items-center justify-center p-2 rounded-xl border-2 border-rose-200 shadow-md">
                                        @if($primaryImage)
                                            <a href="{{ route('catalog.show', $product) }}" class="w-full h-full flex items-center justify-center">
                                                <img src="{{ asset($primaryImage->path) }}" 
                                                     alt="{{ $product->name_product }}" 
                                                     class="max-w-full max-h-full w-auto h-auto object-contain">
                                            </a>
                                        @else
                                            <div class="w-full h-full flex items-center justify-center">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Информация о товаре справа -->
                                    <div class="p-5 flex-1 flex flex-col min-w-0">
                                        <h3 class="text-xl font-bold text-gray-900 mb-3 line-clamp-2">
                                            <a href="{{ route('catalog.show', $product) }}" class="hover:text-rose-600 transition-colors">
                                                {{ $product->name_product }}
                                            </a>
                                        </h3>
                                        
                                        <!-- Наличие -->
                                        <div class="mb-3 flex items-center gap-2">
                                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                            </svg>
                                            <span class="text-base font-semibold text-green-700">Есть в наличии</span>
                                        </div>
                                        
                                        @if($product->description)
                                            <p class="text-sm text-gray-700 dark:text-gray-300 mb-3 line-clamp-2">
                                                {{ $product->description }}
                                            </p>
                                        @endif

                                        <!-- Количество и цена -->
                                        <div class="flex items-center justify-between mt-auto mb-4 pt-4 border-t-2 border-rose-200">
                                            <!-- Количество -->
                                            <div class="flex items-center gap-3">
                                                <span class="text-lg font-semibold text-gray-700">Кол-во:</span>
                                                <form action="{{ route('cart.update', $item) }}" method="POST" class="flex items-center gap-3">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="number" 
                                                           name="quantity" 
                                                           value="{{ $item->quantity }}" 
                                                           min="1" 
                                                           max="{{ $product->quantity }}"
                                                           class="w-20 px-3 py-2 border-2 border-rose-300 rounded-lg text-center text-lg font-bold bg-white text-gray-900 focus:border-rose-500 focus:ring-2 focus:ring-rose-300 transition-all">
                                                    <button type="submit" 
                                                            class="px-5 py-2 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white rounded-lg font-bold shadow-md hover:shadow-lg transition-all transform hover:scale-105">
                                                        Обновить
                                                    </button>
                                                </form>
                                            </div>

                                            <!-- Цена -->
                                            <div class="text-right">
                                                <p class="text-sm text-gray-600 mb-1">Цена за шт.</p>
                                                <p class="text-lg font-bold text-gray-900 mb-2">
                                                    {{ number_format($item->price, 0, '.', ' ') }} руб./шт
                                                </p>
                                                <p class="text-sm text-gray-600 mb-1">Итого:</p>
                                                <p class="text-2xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                                    {{ number_format($item->total, 0, '.', ' ') }} ₽
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Кнопка удаления -->
                                        <div class="mt-3 flex justify-end">
                                            <form action="{{ route('cart.remove', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="px-6 py-2.5 bg-gradient-to-r from-red-500 to-rose-500 hover:from-red-600 hover:to-rose-600 text-white rounded-lg font-bold shadow-md hover:shadow-lg transition-all transform hover:scale-105"
                                                        onclick="return confirm('Вы уверены, что хотите удалить этот товар из корзины?')">
                                                    🗑️ Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Итого -->
                        <div class="mt-10 pt-8 border-t-4 border-rose-300">
                            <div class="flex justify-between items-center mb-8 bg-gradient-to-r from-rose-100 to-pink-100 p-6 rounded-2xl border-2 border-rose-300">
                                <span class="text-3xl font-bold text-gray-900">
                                    Итого:
                                </span>
                                <span class="text-4xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                    {{ number_format($total, 0, '.', ' ') }} ₽
                                </span>
                            </div>

                            <!-- Кнопки действий -->
                            <div class="flex flex-col sm:flex-row gap-5">
                                <a href="{{ route('catalog.index') }}" 
                                   class="flex-1 px-8 py-4 border-2 border-rose-300 text-gray-700 rounded-xl font-bold hover:bg-rose-50 transition-all text-center shadow-md hover:shadow-lg transform hover:scale-105">
                                    ⬅️ Продолжить покупки
                                </a>
                                @auth
                                    <a href="{{ route('cart.checkout') }}" 
                                       class="flex-1 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white px-8 py-4 rounded-xl font-bold transition-all text-center shadow-lg hover:shadow-xl transform hover:scale-105">
                                        ✓ Оформить заказ
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" 
                                       class="flex-1 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white px-8 py-4 rounded-xl font-bold transition-all text-center shadow-lg hover:shadow-xl transform hover:scale-105">
                                        🔑 Войти для оформления заказа
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <!-- Пустая корзина -->
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                    <div class="p-16 text-center">
                        <div class="mb-8 relative">
                            <div class="mx-auto w-32 h-32 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full flex items-center justify-center border-4 border-rose-300 shadow-lg">
                                <svg class="w-20 h-20 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                            <div class="absolute top-0 right-1/2 mr-[-60px] text-6xl animate-bounce">
                                🛒
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">
                            Ваша корзина пуста
                        </h3>
                        <p class="text-gray-600 text-lg mb-8 max-w-md mx-auto">
                            Добавьте товары из нашего каталога, чтобы они появились здесь
                        </p>
                        <a href="{{ route('catalog.index') }}" 
                           class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white text-lg rounded-xl font-bold shadow-lg hover:shadow-2xl transition-all transform hover:scale-105">
                            🍰 Перейти в каталог
                            <svg class="ml-3 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>


