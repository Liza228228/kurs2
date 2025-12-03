<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            О нас
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-8 md:p-12">
                    <!-- Заголовок -->
                    <div class="text-center mb-8">
                        <h1 class="text-4xl font-bold bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent mb-4">
                            Добро пожаловать в кондитерскую Fancy
                        </h1>
                        <p class="text-lg text-gray-700 font-medium">
                            Мы создаем сладкие моменты с любовью и вниманием к деталям
                        </p>
                    </div>

                    <!-- О нас -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-rose-700 mb-4">О нашей кондитерской</h2>
                        <div class="prose max-w-none text-gray-700">
                            <p class="mb-4 text-base leading-relaxed">
                                Кондитерская Fancy — это место, где традиции встречаются с инновациями. 
                                Мы специализируемся на создании изысканных кондитерских изделий, которые 
                                радуют не только вкусом, но и внешним видом.
                            </p>
                            <p class="mb-4 text-base leading-relaxed">
                                Наша команда опытных кондитеров использует только натуральные ингредиенты 
                                высочайшего качества. Каждое изделие создается вручную с особой заботой 
                                и вниманием к деталям.
                            </p>
                            <p class="text-base leading-relaxed">
                                Мы гордимся тем, что можем предложить широкий ассортимент тортов, пирожных, 
                                десертов и других сладостей на любой вкус. От классических рецептов до 
                                современных авторских десертов — у нас найдется что-то особенное для каждого.
                            </p>
                        </div>
                    </div>

                    <!-- Расписание работы -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-rose-700 mb-4">Режим работы</h2>
                        <div class="bg-gradient-to-br from-rose-50 to-pink-50 border-2 border-rose-200 rounded-xl p-6">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 font-medium">Понедельник - Пятница:</span>
                                    <span class="text-rose-700 font-bold">09:00 - 20:00</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 font-medium">Суббота:</span>
                                    <span class="text-rose-700 font-bold">10:00 - 19:00</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700 font-medium">Воскресенье:</span>
                                    <span class="text-rose-700 font-bold">10:00 - 18:00</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Контакты -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-rose-700 mb-4">Контакты</h2>
                        <div class="bg-gradient-to-br from-rose-50 to-pink-50 border-2 border-rose-200 rounded-xl p-6">
                            <div class="space-y-3">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-rose-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">г. Иркутск, ул. Примерная, д. 123</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-rose-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">+7 (3952) 123-456</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-rose-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-gray-700 font-medium">info@fancy-cake.ru</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Кнопка назад -->
                    <div class="text-center mt-8">
                        <a href="{{ route('index') }}" class="inline-block px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white font-bold rounded-xl shadow-md">
                            Вернуться на главную
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

