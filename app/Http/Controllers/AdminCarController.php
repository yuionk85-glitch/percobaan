<?php
// app/Http/Controllers/AdminCarController.php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminCarController extends Controller
{
    // 1. READ (Index)
    public function index()
    {
        $cars = Car::latest()->paginate(10);
        return view('admin.cars.index', compact('cars'));
    }

    // 2. CREATE (Form)
    public function create()
    {
        return view('admin.cars.create');
    }

    // 3. CREATE (Store Logic) - Handling File Upload
   // app/Http/Controllers/AdminCarController.php (Hanya method store)

public function store(Request $request)
{
    $request->validate([
        'brand' => 'required|string|max:255',
        'model' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:' . date('Y'),
        'mileage' => 'required|integer|min:0', // Pastikan mileage juga divalidasi
        'price' => 'required|numeric|min:0', // <-- HARGA
        'description' => 'nullable|string',   // <-- DESKRIPSI
        'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $data = $request->except('photo');
    
    if ($request->hasFile('photo')) {
        $data['photo_path'] = $request->file('photo')->store('cars', 'public');
    }

    Car::create($data);

    // Navigasi: Redirect ke halaman daftar mobil setelah sukses
    return redirect()->route('admin.cars.index')
                     ->with('success', 'Mobil berhasil ditambahkan!');
}
    
    // 4. DELETE
    public function destroy(Car $car)
    {
        // Hapus file foto terkait jika ada
        if ($car->photo_path) {
            Storage::disk('public')->delete($car->photo_path);
        }
        
        $car->delete();
        
        return redirect()->route('admin.cars.index')
                         ->with('success', 'Mobil berhasil dihapus!');
    }
    // Tambahkan methods 'edit' dan 'update' untuk UPDATE
}