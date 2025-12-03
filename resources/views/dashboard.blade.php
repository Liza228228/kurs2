<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gradient-to-br from-rose-50 via-peach-50 to-pink-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-2xl border-2 border-rose-200">
                <div class="p-8">
                    <div class="text-center">
                        <div class="mb-6">
                            <div class="mx-auto w-24 h-24 bg-gradient-to-br from-rose-100 to-pink-100 rounded-full flex items-center justify-center border-4 border-rose-300 shadow-lg">
                                <svg class="w-12 h-12 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-4">
                            Добро пожаловать!
                        </h3>
                        <p class="text-xl text-rose-700 font-semibold mb-6">
                            {{ __("You're logged in!") }}
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center mt-8">
                            <a href="{{ route('catalog.index') }}" 
                               class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-rose-500 to-pink-500 hover:from-rose-600 hover:to-pink-600 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transition-all transform hover:scale-105">
                                🍰 Перейти в каталог
                            </a>
                            <a href="{{ route('profile.edit') }}" 
                               class="inline-flex items-center px-6 py-3 border-2 border-rose-300 text-rose-700 font-bold rounded-xl hover:bg-rose-50 transition-all shadow-md hover:shadow-lg">
                                👤 Мой профиль
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
