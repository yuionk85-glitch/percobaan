<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Selamat Datang, {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="bg-black text-white py-16 md:py-24">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="relative rounded-xl overflow-hidden shadow-2xl shadow-red-500/50 mb-16">
                
                <img src="" 
                     alt="New Fortuner G Type Commitment" 
                     class="w-full h-auto max-h-[600px] object-cover opacity-70">

                <div class="absolute inset-0 bg-black bg-opacity-50 p-8 md:p-16 flex flex-col justify-end">
                    
                    <h1 class="text-3xl md:text-6xl font-extrabold text-red-500 leading-none mb-4 uppercase">
                        COMMITMENT TO GREATNESS
                    </h1>
                    
                    <h2 class="text-2xl md:text-4xl font-light mb-8">
                        Temukan Kualitas Mobil Bersertifikat CarSome
                    </h2>
                    
                    <a href="{{ route('dashboard') }}" 
                       class="inline-flex items-center justify-center w-full md:w-auto px-8 py-4 text-xl font-bold rounded-lg 
                              bg-red-600 hover:bg-red-700 transition duration-300 shadow-xl shadow-red-600/50">
                        JELAJAHI KATALOG MOBIL &rarr;
                    </a>
                </div>
            </div>

            <div class="text-center py-10">
                <h3 class="text-4xl font-extrabold text-white mb-12">
                    Teknologi Eksklusif CarSome
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="p-6 bg-gray-900 rounded-xl shadow-lg border border-gray-700">
                        <img src="" 
                             alt="Sertifikasi Kendaraan" 
                             class="w-full h-40 object-cover rounded-lg mb-4">
                        
                        <p class="text-xl font-extrabold text-blue-400 uppercase mb-2">
                            <i class="fas fa-check-circle"></i> HEV Certified
                        </p>
                        <h4 class="text-2xl font-bold mb-3">
                            Lulus Inspeksi 175 Titik
                        </h4>
                        <p class="text-gray-400 text-sm mb-6">
                            Setiap mobil melalui inspeksi ketat untuk menjamin mesin, transmisi, dan sasis dalam kondisi prima.
                        </p>
                        <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 border border-red-500 text-red-500 font-semibold rounded-lg hover:bg-red-500 hover:text-white transition duration-300">
                            Lihat Stok Mobil
                        </a>
                    </div>

                    <div class="p-6 bg-gray-900 rounded-xl shadow-lg border border-gray-700">
                        <img src="" 
                             alt="Transparansi Harga" 
                             class="w-full h-40 object-cover rounded-lg mb-4">
                             
                        <p class="text-xl font-extrabold text-yellow-400 uppercase mb-2">
                            <i class="fas fa-hand-holding-usd"></i> PHEV Price Check
                        </p>
                        <h4 class="text-2xl font-bold mb-3">
                            Harga Jelas, Tanpa Biaya Tersembunyi
                        </h4>
                        <p class="text-gray-400 text-sm mb-6">
                            Harga yang tertera adalah harga OTR (On The Road) yang final, tanpa ada biaya tambahan tak terduga.
                        </p>
                        <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 border border-red-500 text-red-500 font-semibold rounded-lg hover:bg-red-500 hover:text-white transition duration-300">
                            Lihat Stok Mobil
                        </a>
                    </div>
                    
                    <div class="p-6 bg-gray-900 rounded-xl shadow-lg border border-gray-700">
                        <img src="" 
                             alt="Garansi Tambahan" 
                             class="w-full h-40 object-cover rounded-lg mb-4">
                             
                        <p class="text-xl font-extrabold text-green-400 uppercase mb-2">
                            <i class="fas fa-shield-alt"></i> BEV Warranty
                        </p>
                        <h4 class="text-2xl font-bold mb-3">
                            Garansi Tambahan 1 Tahun
                        </h4>
                        <p class="text-gray-400 text-sm mb-6">
                            Dapatkan ketenangan pikiran dengan garansi mesin dan transmisi ekstra selama 12 bulan.
                        </p>
                        <a href="{{ route('dashboard') }}" class="inline-block px-6 py-3 border border-red-500 text-red-500 font-semibold rounded-lg hover:bg-red-500 hover:text-white transition duration-300">
                            Lihat Stok Mobil
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-16 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-gray-400 hover:text-red-400 underline">
                        Keluar dari Akun
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>