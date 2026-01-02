<?php
namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class BuyerCarController extends Controller
{
    /**
     * Menampilkan halaman detail mobil tertentu.
     * Menggunakan Route Model Binding untuk mendapatkan objek Car.
     */
    public function show(Car $car)
    {
        // Pastikan mobil belum terjual sebelum ditampilkan
        if ($car->is_sold) {
            return redirect()->route('dashboard')->with('error', 'Mobil ini sudah terjual.');
        }
        
        // Kirim objek mobil ke view detail
        return view('buyer.cars.show', compact('car'));
    }
}