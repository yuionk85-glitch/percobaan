<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Halo, ' . Auth::user()->name . '! Selamat datang di Pusat Akun CarSome.') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-2xl font-bold mb-6 border-b pb-2">Status Pesanan Aktif</h3>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        
                        <div class="bg-indigo-100 p-6 rounded-lg shadow-md border-l-4 border-indigo-500">
                            <p class="text-lg font-semibold text-indigo-700 mb-2">SUV Toyota Rush 2022</p>
                            <p class="text-4xl font-extrabold text-indigo-900">Menunggu Verifikasi</p>
                            <p class="mt-3 text-sm text-gray-600">Terakhir diperbarui: 2 Jam lalu</p>
                        </div>

                        <div class="bg-yellow-100 p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                            <p class="text-lg font-semibold text-yellow-700 mb-2">Status Pembayaran Deposit</p>
                            <p class="text-4xl font-extrabold text-yellow-900">Tertunda</p>
                            <p class="mt-3 text-sm text-gray-600">Batas waktu: 3 Hari</p>
                        </div>

                        <div class="bg-green-100 p-6 rounded-lg shadow-md border-l-4 border-green-500">
                            <p class="text-lg font-semibold text-green-700 mb-2">Janji Temu Terdekat</p>
                            <p class="text-4xl font-extrabold text-green-900">Test Drive</p>
                            <p class="mt-3 text-sm text-gray-600">Tanggal: 25 Nov 2025, 14:00 WIB</p>
                        </div>
                    </div>
                    
                    <h3 class="text-2xl font-bold mt-8 mb-4 border-b pb-2">Aktivitas & Riwayat</h3>
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        
                        <div class="bg-gray-50 p-6 rounded-lg shadow">
                            <h4 class="text-xl font-semibold mb-3">Riwayat Pembelian</h4>
                            <ul class="divide-y divide-gray-200">
                                <li class="py-2 flex justify-between">
                                    <span>Honda Civic Type R 2020</span>
                                    <span class="text-green-600">Selesai</span>
                                </li>
                                <li class="py-2 flex justify-between">
                                    <span>Jeep Wrangler Rubicon</span>
                                    <span class="text-red-600">Dibatalkan</span>
                                </li>
                                </ul>
                            <a href="#" class="mt-4 inline-block text-sm text-indigo-600 hover:text-indigo-800">Lihat Semua Riwayat</a>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg shadow">
                            <h4 class="text-xl font-semibold mb-3">Mobil Favorit Anda</h4>
                            <ul class="space-y-3">
                                <li class="text-lg font-medium">Mercedes Benz C300 (W206)</li>
                                <li class="text-lg font-medium">BMW M4 Competition</li>
                                <li class="text-lg font-medium">Honda CRV Turbo 2023</li>
                            </ul>
                            <a href="#" class="mt-4 inline-block text-sm text-indigo-600 hover:text-indigo-800">Lihat Wishlist Lengkap</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>