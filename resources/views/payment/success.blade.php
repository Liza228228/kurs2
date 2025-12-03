<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            {{ __('Статус платежа') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-8">
                    <div class="text-center mb-6">
                        <div class="mx-auto w-20 h-20 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full flex items-center justify-center border-4 border-rose-300 shadow-lg mb-4">
                            <span class="text-3xl">⏳</span>
                        </div>
                        <h1 class="text-3xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">
                            Обработка платежа
                        </h1>
                    </div>
                    
                    <div class="p-6 mb-6 rounded-xl text-center text-lg font-bold bg-gradient-to-r from-yellow-50 to-amber-50 text-yellow-800 border-2 border-yellow-300 shadow-md">
                        ⏳ Ваш платеж обрабатывается...
                    </div>
                    
                    @if(isset($order) && $order)
                    <div class="bg-gradient-to-br from-rose-50 to-pink-50 p-5 rounded-xl mb-6 border-2 border-rose-200">
                        <strong class="text-gray-900 font-bold text-lg">Информация о заказе:</strong><br>
                        <span class="text-gray-700 font-medium">
                            Номер заказа: #<span class="font-bold text-rose-700">{{ $order->id }}</span><br>
                            Сумма: <span class="font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent">{{ number_format($order->total_amount, 0, '.', ' ') }} ₽</span><br>
                            Статус: <span class="font-bold text-rose-700">{{ $order->status }}</span>
                        </span>
                    </div>
                    @endif
                    
                    <div class="bg-gradient-to-r from-rose-50 to-pink-50 p-5 rounded-xl mb-6 text-center border-2 border-rose-200">
                        <p class="text-rose-700 font-medium">
                            Мы получим подтверждение оплаты в течение нескольких минут.<br>
                            Информация о заказе будет обновлена автоматически.
                        </p>
                    </div>
                    
                    <div class="text-center mt-6">
                        <a href="{{ route('cart.index') }}" 
                           class="inline-block bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white px-8 py-3 rounded-xl font-bold transition-all shadow-lg hover:shadow-xl transform hover:scale-105">
                            ← Вернуться в корзину
                        </a>
                    </div>
                    
                    <div class="mt-6 text-center text-sm text-rose-600 font-medium">
                        Время: {{ now()->format('d.m.Y H:i:s') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

