<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Mobil Siap Jual CarSome') }}
        </h2>
    </x-slot>

    <div class="py-8 bg-gray-100">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                
                <div x-data="{ open: false }" class="mb-8">
                    
                    <div class="flex justify-end mb-4">
                        <button @click="open = !open" 
                                class="p-3 rounded-full text-white transition duration-300 shadow-md"
                                :class="open ? 'bg-red-800' : 'bg-red-600 hover:bg-red-700'"
                                title="Buka Pencarian dan Filter">
                            <i class="fas fa-search text-lg"></i> 
                        </button>
                    </div>
                    
                    <div x-show="open" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 transform scale-y-0"
                         x-transition:enter-end="opacity-100 transform scale-y-100"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 transform scale-y-100"
                         x-transition:leave-end="opacity-0 transform scale-y-0"
                         class="origin-top p-6 bg-gray-50 rounded-xl shadow-lg border border-red-200">

                        <form action="{{ route('dashboard') }}" method="GET" class="space-y-4">
                            
                            <div>
                                <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Cari Kata Kunci (Merek, Model, Deskripsi)</label>
                                <input type="text" id="search" name="search" placeholder="Contoh: Toyota Fortuner" 
                                       value="{{ request('search') }}"
                                       class="w-full border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-md shadow-sm p-3">
                            </div>
                            
                            <div>
                                <label for="sort" class="block text-sm font-medium text-gray-700 mb-1">Urutkan Berdasarkan</label>
                                <select id="sort" name="sort" class="w-full border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-md shadow-sm p-3">
                                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Tanggal Terbaru</option>
                                    <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                                    <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                                </select>
                            </div>

                            <div class="flex justify-end gap-2 pt-4">
                                <a href="{{ route('dashboard') }}" class="bg-gray-300 text-gray-800 font-semibold px-6 py-3 rounded-md hover:bg-gray-400 transition">
                                    Reset Filter
                                </a>
                                <button type="submit" class="bg-red-700 text-white font-semibold px-6 py-3 rounded-md hover:bg-red-800 transition">
                                    Terapkan Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <h3 class="text-xl font-bold mb-4 text-gray-700">Pilih Berdasarkan Merek</h3>
                <div class="flex flex-wrap justify-start gap-4 mb-10 p-4 border rounded-xl bg-white shadow">
                    @php
                        // Daftar Merek Populer (Sesuaikan dengan data mobil Anda)
                        $popular_brands = ['Toyota', 'Honda', 'Mercedes', 'BMW', 'Nissan', 'Mitsubishi'];
                    @endphp

                    @foreach ($popular_brands as $brand)
                        <a href="{{ route('dashboard', ['brand' => $brand]) }}" 
                           class="flex flex-col items-center p-3 border rounded-lg hover:shadow-lg transition duration-300 ease-in-out 
                                  {{ request('brand') == $brand ? 'bg-red-600 text-white border-red-700' : 'bg-gray-50 border-gray-200 text-gray-800 hover:bg-red-50' }}">
                            <div class="h-8 w-16 flex items-center justify-center text-xs font-bold">
                                {{ $brand }}
                            </div>
                        </a>
                    @endforeach
                </div>

                <h3 class="text-2xl font-extrabold text-gray-800 mb-6 border-b pb-2">Hasil Penelusuran Mobil</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                    @forelse ($cars as $car)
                        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden group transition-all duration-500 hover:shadow-red-300/50">
                            
                            <div class="relative h-48 overflow-hidden">
                                <img src="{{ Storage::url($car->photo_path) }}" 
                                     alt="{{ $car->brand }} {{ $car->model }}" 
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                                
                                <span class="absolute top-3 left-3 text-xs font-bold text-white bg-red-600 px-3 py-1 rounded-full shadow-md">
                                    {{ $car->year }}
                                </span>
                            </div>
                            
                            <div class="p-4 flex flex-col"> 
                                
                                <h4 class="text-xl font-extrabold text-gray-900 leading-tight mb-1">
                                    {{ $car->brand }} **{{ $car->model }}**
                                </h4>
                                <p class="text-sm text-gray-500 mb-3">
                                    {{ number_format($car->mileage, 0, '.', ',') }} km
                                </p>
                                
                                <p class="text-3xl font-black text-red-700 mb-4">
                                    Rp {{ number_format($car->price, 0, ',', '.') }}
                                </p>
                                
                                <p class="text-xs text-gray-600 line-clamp-2 mb-4">
                                    {{ Str::limit($car->description, 50) }}
                                </p>
                                
                                <a href="{{ route('buyer.cars.show', $car) }}" 
                                   class="mt-auto block w-full text-center bg-red-700 text-white font-bold py-3 rounded-xl hover:bg-red-800 transition duration-300 shadow-lg shadow-red-500/50">
                                    Lihat Detail &rarr;
                                </a>
                            </div>
                        </div>
                    @empty
                        <p class="text-center text-gray-500 col-span-full py-10">Tidak ada mobil yang ditemukan sesuai kriteria pencarian Anda.</p>
                    @endforelse
                </div>
                
                <div class="mt-10">
                    {{ $cars->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>