<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Laptop - LaptopReco</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-gray-800 font-sans antialiased">

    <nav class="flex items-center justify-between px-6 py-4 bg-white/70 backdrop-blur-lg shadow-sm sticky top-0 z-50">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600 tracking-tighter">
            Laptop<span class="text-gray-800">Reco.</span>
        </a>
        <div class="space-x-4">
            <a href="{{ route('home') }}" class="text-gray-600 hover:text-indigo-600 font-semibold">Beranda</a>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="flex flex-col md:flex-row gap-8">
            
            <aside class="w-full md:w-1/4">
                <div class="glass-card p-6 rounded-3xl shadow-sm sticky top-24 border border-white/20">
                    <h2 class="text-lg font-bold mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                        Filter Pencarian
                    </h2>
                    
                    <form action="{{ route('laptop.explore') }}" method="GET">
                        <div class="mb-6">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Keyword</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Cari model atau brand..." 
                                class="w-full bg-white/50 border-white/30 rounded-xl focus:ring-indigo-500 focus:border-indigo-500 text-sm backdrop-blur-sm">
                        </div>

                        <div class="mb-8">
                            <label class="block text-sm font-semibold text-gray-600 mb-2">Kategori</label>
                            <select name="category" class="w-full bg-white/50 border-white/30 rounded-xl text-sm backdrop-blur-sm focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">Semua Kategori</option>
                                <option value="Gaming" {{ request('category') == 'Gaming' ? 'selected' : '' }}>Gaming</option>
                                <option value="Office" {{ request('category') == 'Office' ? 'selected' : '' }}>Office</option>
                                <option value="Student" {{ request('category') == 'Student' ? 'selected' : '' }}>Student</option>
                            </select>
                        </div>

                        <button type="submit" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-200 transform hover:scale-[1.02]">
                            Terapkan Filter
                        </button>
                        
                        <a href="{{ route('laptop.explore') }}" class="block text-center mt-4 text-sm text-gray-400 hover:text-indigo-600 transition">
                            Reset Filter
                        </a>
                    </form>
                </div>
            </aside>

            <div class="w-full md:w-3/4">
                <div class="mb-8 p-4 bg-indigo-50/30 rounded-2xl border border-indigo-100/20 backdrop-blur-sm">
                    <h1 class="text-2xl font-bold text-gray-900">
                        @if(request('search')) 
                            Hasil untuk <span class="text-indigo-600">"{{ request('search') }}"</span> 
                        @else 
                            Semua Katalog Laptop 
                        @endif
                    </h1>
                    <p class="text-gray-500 text-sm mt-1">Ditemukan {{ $laptops->count() }} pilihan terbaik</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($laptops as $laptop)
                        <div class="glass-card rounded-3xl overflow-hidden hover:shadow-xl transition-all duration-300 group transform hover:-translate-y-1">
                            <div class="h-44 bg-white/40 overflow-hidden relative">
                                @if($laptop->image)
                                    <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-indigo-200 font-bold uppercase tracking-widest italic">
                                        No Photo
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3">
                                    <span class="text-[10px] font-bold uppercase text-indigo-600 bg-white/80 backdrop-blur-md px-2.5 py-1 rounded-lg border border-white/50">
                                        {{ $laptop->category }}
                                    </span>
                                </div>
                            </div>
                            <div class="p-5">
                                <h3 class="font-bold text-gray-900 truncate text-lg group-hover:text-indigo-600 transition">{{ $laptop->name }}</h3>
                                <p class="text-sm text-gray-500 mb-4">{{ $laptop->brand }}</p>
                                
                                <div class="flex items-center justify-between border-t border-white/20 pt-4">
                                    <p class="text-lg font-black text-indigo-600">
                                        Rp{{ number_format($laptop->price, 0, ',', '.') }}
                                    </p>
                                    <a href="{{ route('laptop.detail', $laptop->id) }}" class="p-2 bg-white/60 hover:bg-indigo-600 hover:text-white rounded-xl transition-all shadow-sm">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full py-24 glass-card rounded-3xl text-center border-dashed border-2 border-indigo-200/50">
                            <div class="mb-4 flex justify-center text-indigo-300">
                                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <p class="text-gray-500 text-xl font-medium">Maaf, laptop tidak ditemukan.</p>
                            <a href="{{ route('laptop.explore') }}" class="mt-4 inline-block text-indigo-600 hover:underline font-semibold">Lihat semua laptop &rarr;</a>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </main>
</body>
</html>