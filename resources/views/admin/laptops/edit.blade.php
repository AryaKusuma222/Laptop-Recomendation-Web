<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Laptop: ') }} {{ $laptop->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('admin.laptops.update', $laptop->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-medium text-sm text-gray-700">Nama Laptop</label>
                            <input type="text" name="name" value="{{ $laptop->name }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Brand</label>
                            <input type="text" name="brand" value="{{ $laptop->brand }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Kategori</label>
                            <select name="category" class="w-full border-gray-300 rounded-md shadow-sm">
                                <option value="Gaming" {{ $laptop->category == 'Gaming' ? 'selected' : '' }}>Gaming</option>
                                <option value="Office" {{ $laptop->category == 'Office' ? 'selected' : '' }}>Office</option>
                                <option value="Student" {{ $laptop->category == 'Student' ? 'selected' : '' }}>Student</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-medium text-sm text-gray-700">Harga</label>
                            <input type="number" name="price" value="{{ $laptop->price }}" class="w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block font-medium text-sm text-gray-700">Deskripsi</label>
                        <textarea name="description" rows="4" class="w-full border-gray-300 rounded-md shadow-sm" required>{{ $laptop->description }}</textarea>
                    </div>

                    <div class="mt-6">
                        <label class="block font-medium text-sm text-gray-700">Ganti Foto (Kosongkan jika tidak ingin ganti)</label>
                        @if($laptop->image)
                            <img src="{{ asset('storage/'.$laptop->image) }}" class="w-32 h-20 object-cover mb-2 rounded">
                        @endif
                        <input type="file" name="image" class="mt-1 block w-full text-sm text-gray-500" />
                    </div>

                    <div class="mt-8 flex justify-end space-x-3">
                        <a href="{{ route('admin.laptops.index') }}" class="bg-gray-200 py-2 px-6 rounded-lg">Batal</a>
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg">
                            Update Laptop
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>