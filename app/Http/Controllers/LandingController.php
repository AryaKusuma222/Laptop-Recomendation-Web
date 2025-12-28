<?php

namespace App\Http\Controllers;

use App\Models\Laptop; // Import Model Laptop
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Ambil semua data laptop dari database
        $laptops = Laptop::all();
        
        // Kirim data ke view welcome
        return view('welcome', compact('laptops'));
    }
    public function show(Laptop $laptop)
    {
    // Mengambil data laptop berdasarkan ID yang diklik
    return view('detail', compact('laptop'));
    }
    public function explore(Request $request)
{
    // Memulai query dari model Laptop
    $query = Laptop::query();

    // Filter berdasarkan Keyword Nama/Brand
    if ($request->has('search') && $request->search != '') {
        $query->where('name', 'like', '%' . $request->search . '%')
            ->orWhere('brand', 'like', '%' . $request->search . '%');
    }

    // Filter berdasarkan Kategori
    if ($request->has('category') && $request->category != '') {
        $query->where('category', $request->category);
    }

    // Ambil data dengan urutan terbaru
    $laptops = $query->latest()->get();

    return view('explore', compact('laptops'));
}
}