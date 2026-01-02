<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Mobil Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('admin.cars.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <x-input-label for="brand" :value="__('Merek')" />
                            <x-text-input id="brand" name="brand" type="text" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('brand')" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="model" :value="__('Model')" />
                            <x-text-input id="model" name="model" type="text" class="mt-1 block w-full" required />
                            <x-input-error class="mt-2" :messages="$errors->get('model')" />
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                            <div>
                                <x-input-label for="year" :value="__('Tahun')" />
                                <x-text-input id="year" name="year" type="number" class="mt-1 block w-full" required max="{{ date('Y') }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('year')" />
                            </div>
                            <div>
                                <x-input-label for="mileage" :value="__('Jarak Tempuh (km)')" />
                                <x-text-input id="mileage" name="mileage" type="number" class="mt-1 block w-full" required min="0" />
                                <x-input-error class="mt-2" :messages="$errors->get('mileage')" />
                            </div>
                            <div>
                                <x-input-label for="price" :value="__('Harga (Rp)')" />
                                <x-text-input id="price" name="price" type="number" step="100000" class="mt-1 block w-full" required min="0" />
                                <x-input-error class="mt-2" :messages="$errors->get('price')" />
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <x-input-label for="description" :value="__('Deskripsi Mobil')" />
                            <textarea id="description" name="description" rows="4" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm mt-1 block w-full"></textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('description')" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="photo" :value="__('Foto Mobil')" />
                            <input id="photo" name="photo" type="file" class="mt-1 block w-full border border-gray-300 rounded-md p-2" accept="image/*" />
                            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
                        </div>

                        <div class="flex items-center justify-end">
                            <x-primary-button class="bg-red-700 hover:bg-red-800">
                                {{ __('Simpan Mobil') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>