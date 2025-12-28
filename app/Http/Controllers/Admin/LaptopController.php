<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaptopController extends Controller
{
    public function index()
    {
        $laptops = Laptop::latest()->get();
        return view('admin.laptops.index', compact('laptops'));
    }

    public function create()
    {
        return view('admin.laptops.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('laptops', 'public');
        }

        Laptop::create([
            'name' => $request->name,
            'brand' => $request->brand,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.laptops.index')->with('success', 'Laptop berhasil ditambahkan!');
    }

    public function edit(Laptop $laptop)
    {
        return view('admin.laptops.edit', compact('laptop'));
    }

    public function update(Request $request, Laptop $laptop)
    {
        $request->validate([
            'name' => 'required',
            'brand' => 'required',
            'category' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'brand' => $request->brand,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($laptop->image) {
                Storage::disk('public')->delete($laptop->image);
            }
            // Simpan gambar baru
            $data['image'] = $request->file('image')->store('laptops', 'public');
        }

        $laptop->update($data);

        return redirect()->route('admin.laptops.index')->with('success', 'Data laptop berhasil diperbarui!');
    }

    public function destroy(Laptop $laptop)
    {
        // Hapus gambar dari storage sebelum hapus data dari database
        if ($laptop->image) {
            Storage::disk('public')->delete($laptop->image);
        }

        $laptop->delete();

        return redirect()->route('admin.laptops.index')->with('success', 'Laptop berhasil dihapus!');
    }
}