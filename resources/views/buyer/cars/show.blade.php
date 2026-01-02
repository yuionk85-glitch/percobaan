<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $car->brand }} {{ $car->model }} - Detail Produk
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden p-8">
                
                <div class="flex flex-col md:flex-row justify-between items-start border-b pb-6 mb-6">
                    <div>
                        <p class="text-sm font-semibold text-red-600 uppercase mb-1">Stock Tersedia</p>
                        <h1 class="text-4xl font-extrabold text-gray-900 leading-tight">
                            {{ $car->brand }} {{ $car->model }}
                        </h1>
                        <p class="text-xl text-gray-600 mt-1">{{ $car->year }} | {{ number_format($car->mileage, 0, '.', ',') }} KM</p>
                    </div>
                    <div class="mt-4 md:mt-0">
                        <p class="text-xl font-medium text-gray-500">Mulai dari</p>
                        <p class="text-5xl font-black text-green-700">
                            Rp {{ number_format($car->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    
                    <div class="lg:col-span-2 relative">
                        <img src="{{ Storage::url($car->photo_path) }}" 
                             alt="Foto {{ $car->brand }} {{ $car->model }}" 
                             class="w-full h-auto max-h-[500px] object-cover rounded-xl shadow-lg border border-gray-200">
                        <div class="mt-4 flex gap-2">
                            <span class="text-xs text-gray-500">Lihat 4 foto lainnya...</span>
                        </div>
                    </div>
                    
                    <div class="lg:col-span-1 space-y-6">
                        <div class="bg-red-50 p-6 rounded-xl border border-red-300 shadow-md">
                            <h3 class="text-2xl font-bold text-red-800 mb-4">Minat dengan Mobil Ini?</h3>
                            <a href="#" class="w-full block text-center bg-red-700 text-white font-bold text-lg py-3 rounded-lg hover:bg-red-800 transition duration-300 shadow-lg shadow-red-500/50">
                                Hubungi Kami Sekarang!
                            </a>
                            <p class="text-sm text-gray-600 mt-3 text-center">Stok terbatas. Cepat hubungi tim CarSome.</p>
                        </div>

                        <div class="p-4 border rounded-xl bg-gray-50">
                            <h4 class="font-bold text-gray-700 mb-3">Spesifikasi Cepat:</h4>
                            <ul class="text-sm space-y-2 text-gray-600">
                                <li><strong>Tipe Bahan Bakar:</strong> Bensin/Diesel (Asumsi)</li>
                                <li><strong>Transmisi:</strong> Otomatis (Asumsi)</li>
                                <li><strong>Warna:</strong> Putih (Asumsi)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t">
                    <h2 class="text-3xl font-extrabold text-gray-900 mb-5">Deskripsi Lengkap</h2>
                    <div class="prose max-w-none text-lg text-gray-700 leading-relaxed">
                        <p>{{ $car->description }}</p>

                        <h3 class="text-2xl font-bold mt-8 mb-4 border-b pb-2">Fitur Unggulan</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div class="text-center p-3 border rounded-lg">
                                <i class="fas fa-headset text-2xl text-red-600 mb-2"></i>
                                <p class="text-sm font-medium">Head Unit 9"</p>
                            </div>
                            <div class="text-center p-3 border rounded-lg">
                                <i class="fas fa-tachometer-alt text-2xl text-red-600 mb-2"></i>
                                <p class="text-sm font-medium">Adaptive A/C</p>
                            </div>
                            <div class="text-center p-3 border rounded-lg">
                                <i class="fas fa-lock text-2xl text-red-600 mb-2"></i>
                                <p class="text-sm font-medium">Hill Start Assist</p>
                            </div>
                            <div class="text-center p-3 border rounded-lg">
                                <i class="fas fa-wheelchair text-2xl text-red-600 mb-2"></i>
                                <p class="text-sm font-medium">Alloy Wheel R20</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('dashboard') }}" class="text-red-700 hover:text-red-900 font-semibold flex items-center">
                        &larr; Kembali ke Katalog Mobil
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>