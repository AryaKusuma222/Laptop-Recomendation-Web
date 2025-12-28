<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Daftar Laptop Rekomendasi') }}
            </h2>
            <a href="{{ route('admin.laptops.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg text-sm transition">
                + Tambah Laptop
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border-l-4 border-green-500 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b-2 border-gray-100">
                                    <th class="py-3 px-4 font-bold uppercase text-sm text-gray-600">Gambar</th>
                                    <th class="py-3 px-4 font-bold uppercase text-sm text-gray-600">Nama & Brand</th>
                                    <th class="py-3 px-4 font-bold uppercase text-sm text-gray-600">Kategori</th>
                                    <th class="py-3 px-4 font-bold uppercase text-sm text-gray-600">Harga</th>
                                    <th class="py-3 px-4 font-bold uppercase text-sm text-gray-600 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laptops as $laptop)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition">
                                        <td class="py-4 px-4">
                                            @if($laptop->image)
                                                <img src="{{ asset('storage/' . $laptop->image) }}" class="w-20 h-12 object-cover rounded shadow-sm">
                                            @else
                                                <div class="w-20 h-12 bg-gray-200 rounded flex items-center justify-center text-[10px] text-gray-400">No Image</div>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="font-bold text-gray-800">{{ $laptop->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $laptop->brand }}</div>
                                        </td>
                                        <td class="py-4 px-4">
                                            <span class="px-2 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-semibold">
                                                {{ $laptop->category }}
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 font-medium text-gray-700">
                                            Rp {{ number_format($laptop->price, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 px-4">
                                            <div class="flex justify-center items-center space-x-4">
                                                <a href="{{ route('admin.laptops.edit', $laptop->id) }}" class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit</a>
                                                
                                                <form action="{{ route('admin.laptops.destroy', $laptop->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus laptop ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800 font-semibold text-sm">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-gray-500">Belum ada data laptop. Klik "+ Tambah Laptop" untuk memulai.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>