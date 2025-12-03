<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            Создание отчетов
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Информация -->
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 border-2 border-blue-300 rounded-xl p-6 shadow-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-base font-bold text-blue-800">
                            Информация об отчетах
                        </h3>
                        <div class="mt-2 text-sm text-blue-700 font-medium">
                            <p>Выберите тип отчета и период для генерации PDF-документа с подробной статистикой</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Отчет по заказам -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-xl">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-rose-700">
                                Отчет по заказам
                            </h3>
                            <p class="text-sm text-gray-700 font-medium">
                                Список всех заказов за период с детальной информацией и статистикой
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.reports.orders') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label for="orders_date_from" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата начала
                            </label>
                            <input type="date" id="orders_date_from" name="date_from" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div>
                            <label for="orders_date_to" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата окончания
                            </label>
                            <input type="date" id="orders_date_to" name="date_to" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white font-bold rounded-xl shadow-md">
                                Сформировать PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Финансовый отчет -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-gradient-to-br from-green-100 to-emerald-100 rounded-xl">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-rose-700">
                                Финансовый отчет
                            </h3>
                            <p class="text-sm text-gray-700 font-medium">
                                Анализ выручки, статистика продаж и топ товаров
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.reports.finance') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label for="finance_date_from" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата начала
                            </label>
                            <input type="date" id="finance_date_from" name="date_from" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div>
                            <label for="finance_date_to" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата окончания
                            </label>
                            <input type="date" id="finance_date_to" name="date_to" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white font-bold rounded-xl shadow-md">
                                Сформировать PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Отчет по статистике продукции -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-rose-700">
                                Отчет по статистике продукции
                            </h3>
                            <p class="text-sm text-gray-700 font-medium">
                                Статистика заказов продукции и топ продукции
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.reports.products') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @csrf
                        <div>
                            <label for="products_date_from" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата начала
                            </label>
                            <input type="date" id="products_date_from" name="date_from" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div>
                            <label for="products_date_to" class="block text-sm font-semibold text-rose-700 mb-2">
                                Дата окончания
                            </label>
                            <input type="date" id="products_date_to" name="date_to" required
                                   class="w-full px-4 py-2 border-2 border-rose-300 rounded-xl focus:ring-2 focus:ring-rose-500 focus:border-rose-500 shadow-sm">
                        </div>
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white font-bold rounded-xl shadow-md">
                                Сформировать PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Отчет по складу -->
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-6">
                    <div class="flex items-center mb-6">
                        <div class="p-3 bg-gradient-to-br from-orange-100 to-amber-100 rounded-xl">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-xl font-bold text-rose-700">
                                Отчет по складу
                            </h3>
                            <p class="text-sm text-gray-700 font-medium">
                                Информация о складах и ингредиентах на складах
                            </p>
                        </div>
                    </div>

                    <form action="{{ route('admin.reports.warehouse') }}" method="POST">
                        @csrf
                        <div class="flex items-end">
                            <button type="submit" class="w-full px-4 py-2 bg-gradient-to-r from-orange-500 to-amber-500 hover:from-orange-600 hover:to-amber-600 text-white font-bold rounded-xl shadow-md">
                                Сформировать PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Установить текущую дату по умолчанию
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const firstDayOfMonth = new Date(new Date().getFullYear(), new Date().getMonth(), 1).toISOString().split('T')[0];
            
            // Установить даты по умолчанию для форм с датами
            document.querySelectorAll('input[name="date_from"]').forEach(input => {
                input.value = firstDayOfMonth;
            });
            
            document.querySelectorAll('input[name="date_to"]').forEach(input => {
                input.value = today;
            });
        });
    </script>
</x-app-layout>

