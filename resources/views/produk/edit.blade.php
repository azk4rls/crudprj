<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Produk') }}
        </h2>
    </x-slot>

    <div class="bg-gray-100 dark:bg-gray-900 py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 lg:p-8">
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Formulir Edit Produk</h3>
                    <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="space-y-6">
                            
                            <div>
                                <x-input-label for="nama" :value="__('Nama Produk')" />
                                <x-text-input id="nama" class="block mt-1 w-full" type="text" name="nama" :value="old('nama', $produk->nama)" required />
                                <x-input-error :messages="$errors->get('nama')" class="mt-2" />
                            </div>
                            
                            <div>
                                <x-input-label for="deskripsi" :value="__('Deskripsi')" />
                                <textarea id="deskripsi" name="deskripsi" rows="4" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                                <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <x-input-label for="harga" :value="__('Harga')" />
                                    <x-text-input id="harga" class="block mt-1 w-full" type="number" name="harga" :value="old('harga', $produk->harga)" required />
                                    <x-input-error :messages="$errors->get('harga')" class="mt-2" />
                                </div>
                                <div>
                                    <x-input-label for="stok" :value="__('Stok')" />
                                    <x-text-input id="stok" class="block mt-1 w-full" type="number" name="stok" :value="old('stok', $produk->stok)" required />
                                    <x-input-error :messages="$errors->get('stok')" class="mt-2" />
                                </div>
                            </div>
                            
                            <div>
                                <x-input-label for="image" :value="__('Ganti Gambar Produk (Opsional)')" />
                                <input id="image" class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400" type="file" name="image">
                                <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                
                                @if ($produk->image)
                                    <div class="mt-4">
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Gambar saat ini:</p>
                                        <img src="{{ asset('storage/' . $produk->image) }}" alt="Gambar Produk" class="w-32 h-32 object-cover rounded-md shadow-lg">
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
                            <a href="{{ route('dashboard') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white mr-4">
                                Batal
                            </a>
                            <x-primary-button>
                                {{ __('Update Produk') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>