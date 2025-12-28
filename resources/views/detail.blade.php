<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $laptop->name }} - LaptopReco</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="text-gray-800 font-sans antialiased">

    <nav class="flex items-center justify-between px-6 py-4 bg-white/70 backdrop-blur-lg shadow-sm sticky top-0 z-50">
        <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600 tracking-tighter">
            Laptop<span class="text-gray-800">Reco.</span>
        </a>
        <a href="{{ route('laptop.explore') }}" class="text-gray-600 hover:text-indigo-600 font-semibold flex items-center transition">
            <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Katalog
        </a>
    </nav>

    <main class="max-w-7xl mx-auto px-6 py-12">
        <div class="glass-card rounded-[3rem] shadow-2xl overflow-hidden border border-white/40">
            <div class="flex flex-col lg:flex-row">
                
                <div class="lg:w-1/2 relative group bg-white/20">
                    @if($laptop->image)
                        <img src="{{ asset('storage/' . $laptop->image) }}" class="w-full h-full min-h-[400px] object-cover transition-transform duration-700 group-hover:scale-105">
                    @else
                        <div class="h-full min-h-[400px] flex items-center justify-center text-indigo-200 bg-indigo-50/50">
                            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        </div>
                    @endif
                    <div class="absolute top-6 left-6">
                        <span class="px-4 py-2 bg-white/80 backdrop-blur-md text-indigo-600 rounded-2xl text-xs font-bold uppercase tracking-widest shadow-sm">
                            {{ $laptop->category }}
                        </span>
                    </div>
                </div>

                <div class="lg:w-1/2 p-8 lg:p-16 flex flex-col justify-center">
                    <p class="text-indigo-500 font-bold tracking-[0.2em] uppercase text-sm mb-2">{{ $laptop->brand }}</p>
                    <h1 class="text-4xl md:text-5xl font-black text-gray-900 leading-tight mb-4">
                        {{ $laptop->name }}
                    </h1>

                    <div class="inline-block mb-8">
                        <span class="text-4xl font-black text-indigo-600 bg-indigo-50/50 px-6 py-2 rounded-2xl backdrop-blur-sm border border-indigo-100/50">
                            Rp {{ number_format($laptop->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 flex items-center mb-3">
                                <svg class="w-5 h-5 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                Spesifikasi Produk
                            </h3>
                            <div class="text-gray-600 leading-relaxed whitespace-pre-line bg-white/30 p-6 rounded-3xl border border-white/20">
                                {{ $laptop->description }}
                            </div>
                        </div>
                    </div>

                    <div class="mt-10">
                        @php
                            $whatsappNumber = '6281234567890'; // GANTI DENGAN NOMOR WHATSAPP ANDA
                            $message = urlencode("Halo Admin LaptopReco, saya tertarik dengan laptop " . $laptop->name . " seharga Rp " . number_format($laptop->price, 0, ',', '.') . ". Apakah stoknya masih tersedia?");
                        @endphp
                        
                        <a href="https://wa.me/{{ $whatsappNumber }}?text={{ $message }}" target="_blank" 
                           class="group w-full bg-indigo-600 text-white font-bold py-5 rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200 flex items-center justify-center space-x-3 transform hover:scale-[1.02]">
                            <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.591-3.849-1.591-5.946 0-6.556 5.332-11.891 11.887-11.891 3.181 0 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.481 8.403 0 6.556-5.332 11.89-11.888 11.89-.2.001-2.15-.021-2.15-.021-2.005.656-5.839 1.906-5.839 1.906zm11.93-21.782c-5.462 0-9.904 4.444-9.904 9.906 0 2.008.599 3.864 1.631 5.412l-.089-.153-.996 3.636 3.731-.969.136.08c1.503.882 3.238 1.348 5.006 1.348 5.465 0 9.906-4.444 9.906-9.906 0-2.645-1.03-5.132-2.901-7.001-1.872-1.871-4.358-2.901-7.003-2.901z"/></svg>
                            <span>Tanyakan Ketersediaan via WhatsApp</span>
                            <svg class="w-5 h-5 transform group-hover:translate-x-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <footer class="py-8 border-t border-white/20 mt-12 text-center text-gray-500 font-medium bg-white/20 backdrop-blur-md">
        &copy; 2025 LaptopReco.
    </footer>

</body>
</html>