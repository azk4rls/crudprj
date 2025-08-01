<x-app-layout>
    <div class="bg-gray-100 dark:bg-gray-900">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 md:p-8 text-gray-900 dark:text-gray-100">
                        
                        <div class="mb-6">
                            <a href="{{ url()->previous() }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                                &larr; Kembali
                            </a>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 md:gap-12">
                            
                            <div class="flex items-center justify-center p-4 bg-gray-200 dark:bg-gray-900/50 rounded-lg">
                                @if($produk->image)
                                    <img src="{{ asset('storage/' . $produk->image) }}" alt="{{ $produk->nama }}" class="max-h-[450px] w-auto object-contain rounded-lg">
                                @else
                                    <div class="flex items-center justify-center h-full w-full bg-gray-300 dark:bg-gray-700 rounded-lg">
                                        <span class="text-gray-500">Tidak ada gambar</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-col">
                                <h1 class="text-4xl lg:text-5xl font-bold tracking-tight text-gray-900 dark:text-white">{{ $produk->nama }}</h1>
                                
                                <div class="mt-4">
                                    <p class="text-3xl tracking-tight text-gray-900 dark:text-white">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                </div>
                                
                                <div class="mt-6">
                                    <div class="flex items-center">
                                        <p class="text-sm text-gray-700 dark:text-gray-300">
                                            Stok: <span class="font-bold">{{ $produk->stok }}</span>
                                        </p>
                                        @if($produk->stok > 0)
                                            <p class="ml-4 pl-4 border-l border-gray-300 dark:border-gray-600 text-sm font-medium text-green-600 dark:text-green-400">Tersedia</p>
                                        @else
                                            <p class="ml-4 pl-4 border-l border-gray-300 dark:border-gray-600 text-sm font-medium text-red-600 dark:text-red-400">Habis</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="mt-6 space-y-6 text-base text-gray-700 dark:text-gray-300">
                                    <p>{{ $produk->deskripsi }}</p>
                                </div>
                                
                                <div class="mt-8">
                                    @if($userOrder)
                                        <p class="text-sm text-yellow-600 dark:text-yellow-400 mb-2">Anda sudah memesan produk ini sebanyak {{ $userOrder->quantity }} item.</p>
                                        <form action="{{ route('order.cancel', $produk->id) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="flex w-full items-center justify-center rounded-md border border-transparent bg-red-600 px-8 py-3 text-base font-medium text-white hover:bg-red-700">
                                                Batalkan Pesanan
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('order.store', $produk->id) }}" method="POST" class="w-full">
                                            @csrf
                                            <div class="flex items-center space-x-4">
                                                <div class="w-1/3">
                                                    <label for="quantity" class="sr-only">Kuantitas</label>
                                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $produk->stok }}" class="block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 shadow-sm" @if($produk->stok <= 0) disabled @endif>
                                                </div>
                                                <button type="submit" class="flex w-full items-center justify-center rounded-md border border-transparent bg-indigo-600 px-8 py-3 text-base font-medium text-white hover:bg-indigo-700" @if($produk->stok <= 0) disabled @endif>
                                                    Pesan Sekarang
                                                </button>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>