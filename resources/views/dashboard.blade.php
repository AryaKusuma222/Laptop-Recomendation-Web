<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white/70 backdrop-blur-md overflow-hidden shadow-sm sm:rounded-3xl border border-white/40 p-8 text-center">
                
                <div class="mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">Selamat Datang, {{ Auth::user()->name }}!</h3>
                    <p class="text-gray-500 mt-2">Anda telah masuk ke sistem manajemen LaptopReco.</p>
                </div>

                <div class="flex flex-col items-center justify-center space-y-4">
                    <div class="p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100 w-full max-w-md">
                        <p class="text-sm font-semibold text-indigo-600 mb-4 uppercase tracking-widest">Menu Administrator</p>
                        
                        <a href="{{ url('/admin/laptops') }}" 
                           class="inline-flex items-center justify-center px-6 py-4 bg-indigo-600 border border-transparent rounded-xl font-bold text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring ring-indigo-300 disabled:opacity-25 transition ease-in-out duration-150 w-full shadow-lg shadow-indigo-200">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                            </svg>
                            Kelola Data Laptop
                        </a>
                    </div>

                    <a href="{{ route('home') }}" class="text-sm text-gray-400 hover:text-indigo-600 transition">
                        &larr; Kembali ke Halaman Publik
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>