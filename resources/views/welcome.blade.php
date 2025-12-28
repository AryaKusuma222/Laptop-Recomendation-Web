<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LaptopReco - Cari Laptop Impian</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .fade-enter { opacity: 0; }
        .fade-exit { opacity: 1; }
    </style>
</head>
<body class="antialiased text-gray-800 font-sans">

    <nav class="flex items-center justify-between px-6 py-4 bg-white/70 backdrop-blur-lg shadow-sm sticky top-0 z-50">
        <div class="text-2xl font-bold text-indigo-600 tracking-tighter">
            Laptop<span class="text-gray-800">Reco.</span>
        </div>
        <div class="space-x-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-indigo-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-indigo-600">Masuk</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow-md shadow-indigo-200">Daftar</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <header class="relative overflow-hidden">
        <div class="max-w-7xl mx-auto">
            <div class="relative z-10 pb-8 sm:pb-16 md:pb-20 lg:max-w-2xl lg:w-full lg:pb-28 xl:pb-32 pt-20 px-6">
                <h1 class="text-4xl tracking-tight font-extrabold text-gray-900 sm:text-5xl md:text-6xl">
                    <span class="block xl:inline">Temukan Laptop</span>
                    <span class="block text-indigo-600">Sesuai Kebutuhanmu</span>
                </h1>
                <p class="mt-3 text-base text-gray-500 sm:mt-5 sm:text-lg sm:max-w-xl sm:mx-auto md:mt-5 md:text-xl lg:mx-0">
                    Bingung pilih laptop untuk coding, desain, atau gaming? Kami bantu rekomendasikan spesifikasi terbaik sesuai budget Anda.
                </p>
                <div class="mt-5 sm:mt-8 sm:flex sm:justify-center lg:justify-start">
                    <div class="rounded-md shadow">
                        <a href="{{ route('laptop.explore') }}" class="w-full flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 md:py-4 md:text-lg md:px-10 transition-all transform hover:scale-105 shadow-lg shadow-indigo-200">
                            Lihat Rekomendasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="lg:absolute lg:inset-y-0 lg:right-0 lg:w-1/2 bg-indigo-50/20 relative overflow-hidden backdrop-blur-sm">
            @if($laptops->count() > 0)
                <div id="hero-slider" class="h-full w-full">
                    @foreach($laptops as $index => $laptop)
                        <div class="slider-item absolute inset-0 transition-opacity duration-1000 ease-in-out {{ $index == 0 ? 'opacity-100' : 'opacity-0' }}">
                            @if($laptop->image)
                                <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-300 font-bold text-4xl uppercase p-10 text-center">
                                    {{ $laptop->name }}
                                </div>
                            @endif
                            <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/70 to-transparent p-10">
                                <span class="text-indigo-300 font-bold uppercase tracking-wider text-sm">{{ $laptop->brand }}</span>
                                <h2 class="text-white text-3xl font-bold">{{ $laptop->name }}</h2>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-full w-full flex items-center justify-center">
                    <div class="text-indigo-200 text-9xl font-bold opacity-20 uppercase rotate-12">LAPTOP</div>
                </div>
            @endif
        </div>
    </header>

    <section id="rekomendasi" class="py-16">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-gray-900">Rekomendasi Terbaru</h2>
                <p class="mt-4 text-lg text-gray-500">Pilihan laptop terbaik yang baru saja ditambahkan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($laptops as $laptop)
                    <div class="glass-card rounded-3xl shadow-sm overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                        <div class="h-56 bg-white/50 flex items-center justify-center overflow-hidden">
                            @if($laptop->image)
                                <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full object-cover transform hover:scale-110 transition-duration-500">
                            @else
                                <div class="text-gray-400 flex flex-col items-center">
                                    <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <span class="text-sm italic">No Image</span>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <span class="text-xs font-bold uppercase text-indigo-600 bg-indigo-100/50 px-3 py-1 rounded-full backdrop-blur-sm">
                                {{ $laptop->category }}
                            </span>
                            <h3 class="mt-3 text-xl font-bold text-gray-900">{{ $laptop->name }}</h3>
                            <p class="mt-2 text-gray-500 text-sm leading-relaxed">{{ Str::limit($laptop->description, 100) }}</p>
                            
                            <div class="mt-6 flex items-center justify-between border-t border-gray-100 pt-4">
                                <span class="text-xl font-black text-indigo-600">Rp {{ number_format($laptop->price, 0, ',', '.') }}</span>
                                <a href="{{ route('laptop.detail', $laptop->id) }}" class="text-indigo-600 hover:text-indigo-800 font-bold text-sm inline-flex items-center group">
                                    Detail 
                                    <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-20 glass-card rounded-3xl">
                        <p class="text-gray-500 italic">Belum ada data laptop untuk ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <footer class="py-8 border-t border-white/20 mt-12 backdrop-blur-md bg-white/30">
        <div class="max-w-7xl mx-auto px-6 text-center text-gray-500 font-medium">
            &copy; 2025 LaptopReco. Created with Laravel 12.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slider-item');
            if (slides.length <= 1) return;

            let currentSlide = 0;

            function nextSlide() {
                slides[currentSlide].classList.replace('opacity-100', 'opacity-0');
                currentSlide = (currentSlide + 1) % slides.length;
                slides[currentSlide].classList.replace('opacity-0', 'opacity-100');
            }

            setInterval(nextSlide, 4000);
        });
    </script>
</body>
</html>