<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            Личный кабинет
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Левая колонка: Персональные данные -->
                <div class="space-y-6">
                    <!-- Информация профиля -->
                    <div class="p-6 sm:p-8 bg-white shadow-xl sm:rounded-2xl border-2 border-rose-200">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    <!-- Изменение пароля -->
                    <div class="p-6 sm:p-8 bg-white shadow-xl sm:rounded-2xl border-2 border-rose-200">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>

                <!-- Правая колонка: Заказы пользователя -->
                <div class="space-y-6">
                    <div class="p-6 sm:p-8 bg-white shadow-xl sm:rounded-2xl border-2 border-rose-200">
                        <header class="mb-6">
                            <h2 class="text-xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                Мои заказы
                            </h2>
                            <p class="mt-2 text-sm text-rose-700 font-medium">
                                История ваших заказов
                            </p>
                        </header>

                        @if($orders->count() > 0)
                            <div class="space-y-4">
                                @foreach($orders as $order)
                                    <div class="border-2 border-rose-200 bg-gradient-to-br from-rose-50 to-pink-50 rounded-xl p-5 hover:shadow-lg transition-all hover:-translate-y-1">
                                        <!-- Заголовок заказа -->
                                        <div class="flex justify-between items-start mb-3">
                                            <div>
                                                <h3 class="font-bold text-gray-900 text-lg">
                                                    Заказ #{{ $order->id }}
                                                </h3>
                                                <p class="text-sm text-rose-700 font-medium mt-1">
                                                    {{ $order->order_date->format('d.m.Y H:i') }}
                                                </p>
                                            </div>
                                            <div class="text-right">
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-bold border-2
                                                    @if($order->status === 'новый') bg-gradient-to-r from-rose-100 to-pink-100 text-rose-700 border-rose-300
                                                    @elseif($order->status === 'в обработке') bg-gradient-to-r from-yellow-50 to-amber-50 text-yellow-800 border-yellow-300
                                                    @elseif($order->status === 'доставляется') bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 border-purple-300
                                                    @elseif($order->status === 'завершен') bg-gradient-to-r from-green-100 to-emerald-100 text-green-700 border-green-300
                                                    @elseif($order->status === 'отменен') bg-gradient-to-r from-red-100 to-rose-100 text-red-700 border-red-300
                                                    @else bg-gradient-to-r from-rose-50 to-pink-50 text-gray-700 border-rose-200
                                                    @endif">
                                                    {{ ucfirst($order->status) }}
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Товары в заказе -->
                                        <div class="space-y-2 mb-3">
                                            @foreach($order->items as $item)
                                                <div class="flex justify-between items-center text-sm p-2 bg-white rounded-lg">
                                                    <div class="flex-1">
                                                        <span class="text-gray-900 font-medium">
                                                            {{ $item->product->name ?? 'Неизвестный товар' }}
                                                        </span>
                                                        <span class="text-rose-600 font-semibold ml-2">
                                                            × {{ $item->quantity }}
                                                        </span>
                                                    </div>
                                                    <span class="text-gray-900 font-bold">
                                                        {{ number_format($item->price * $item->quantity, 2, '.', ' ') }} ₽
                                                    </span>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Итоговая сумма -->
                                        <div class="border-t-2 border-rose-200 pt-3 mt-3">
                                            <div class="flex justify-between items-center">
                                                <span class="font-bold text-gray-900 text-lg">
                                                    Итого:
                                                </span>
                                                <span class="font-bold text-xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                                                    {{ number_format($order->total_amount, 2, '.', ' ') }} ₽
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <div class="mb-4">
                                    <svg class="mx-auto h-16 w-16 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                    </svg>
                                </div>
                                <h3 class="mt-2 text-lg font-bold text-gray-900">
                                    Нет заказов
                                </h3>
                                <p class="mt-2 text-sm text-rose-700 font-medium">
                                    У вас пока нет оформленных заказов
                                </p>
                                <div class="mt-6">
                                    <a href="{{ route('catalog.index') }}" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                        🍰 Перейти в каталог
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
