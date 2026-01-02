<?php
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminCarController; 
use App\Http\Controllers\Auth\AuthenticatedSessionController; 
use App\Models\Car;
use Illuminate\Support\Str; // Tambahkan ini jika menggunakan Str::limit() di view
use App\Http\Controllers\BuyerCarController; 
use App\Http\Controllers\WelcomeAfterLoginController;

/*
|--------------------------------------------------------------------------
| Routes Pengguna yang Sudah Login (Semua Role)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    
    // Logika Dashboard: Mengandung logika pengalihan Admin dan pemuatan data Mobil Pembeli
    Route::get('/dashboard', function () {
        
        /** @var \App\Models\User $user */
        $user = auth()->user();

        // 1. Admin Redirect
        if ($user && $user->role == 1) {
            return redirect()->route('admin.dashboard');
        }

        // 2. Logika Pengambilan Data Mobil untuk Pembeli (role = 0)
        // INISIALISASI QUERY
        $query = Car::where('is_sold', false); 

        // --- SEMUA LOGIKA FILTER, SEARCH, DAN SORT HARUS ADA DI SINI ---

        // A. Pencarian dan Filter
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('brand', 'like', "%{$search}%")
                  ->orWhere('model', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        if ($brand = request('brand')) {
            $query->where('brand', $brand);
        }

        // B. Sorting
        switch (request('sort')) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
            default:
                $query->latest(); 
        }

        // AKHIR EKSEKUSI QUERY DAN PAGINATE
        $cars = $query->paginate(9); 

        // PENGEMBALIAN VIEW
        return view('buyer.dashboard', compact('cars'));
        
    })->name('dashboard'); // <- name('dashboard') DITARUH DI SINI

    Route::get('/car/{car}', [BuyerCarController::class, 'show'])->name('buyer.cars.show');
    
    // Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/welcome', [WelcomeAfterLoginController::class, 'index'])->name('welcome');

// Rute Logout (WAJIB POST) - DI LUAR GROUP 'auth'
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');


Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard Admin
    Route::get('dashboard', function () {
        return view('admin.dashboard'); 
    })->name('dashboard'); // Nama route ini akan menjadi 'admin.dashboard'

    // CRUD Mobil
    Route::resource('cars', AdminCarController::class);
});


// File otentikasi Breeze yang benar
require __DIR__.'/auth.php';