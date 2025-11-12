<div> <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Keranjang Belanja') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($this->cartItems->isEmpty())
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">Keranjang belanja Anda kosong</h3>
                            <p class="mt-1 text-sm text-gray-500">Ayo, mulai belanja produk lokal!</p>
                            <div class="mt-6">
                                <x-primary-button href="{{ route('home') }}" wire:navigate>
                                    Mulai Belanja
                                </x-primary-button>
                            </div>
                        </div>
                    @else
                        <div class="lg:flex lg:space-x-8">
                            
                            <div class="lg:w-2/3">
                                <h3 class="text-xl font-semibold mb-4">Item di Keranjang ({{ $this->cartItems->count() }})</h3>
                                <div class="divide-y divide-gray-200">
                                    @foreach ($this->cartItems as $item)
                                        @if($item->product)
                                        <div wire:key="{{ $item->id }}" class="flex items-start py-6">
                                            <img src="{{ $item->product->image_url ?? 'https://via.placeholder.com/100' }}" alt="{{ $item->product->name }}" class="w-24 h-24 object-cover rounded-md">
                                            
                                            <div class="ml-4 flex-grow">
                                                <h4 class="font-semibold text-lg">{{ $item->product->name }}</h4>
                                                <p class="text-gray-600 text-sm">Rp {{ number_format($item->product->price, 0, ',', '.') }}</p>
                                                
                                                <div class="flex items-center mt-3">
                                                    <button wire:click="decrementQuantity({{ $item->id }})" class="px-2 py-0.5 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">-</button>
                                                    <span class="mx-3 font-medium">{{ $item->quantity }}</span>
                                                    <button wire:click="incrementQuantity({{ $item->id }})" class="px-2 py-0.5 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300">+</button>
                                                </div>
                                            </div>
                                            
                                            <div class="ml-4 flex flex-col items-end">
                                                <span class="font-semibold text-lg">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                                <button wire:click="removeItem({{ $item->id }})" class="text-red-500 hover:text-red-700 text-sm font-medium mt-2">
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <div class="lg:w-1/3 mt-8 lg:mt-0">
                                <div class="bg-gray-50 p-6 rounded-lg shadow-sm sticky top-28">
                                    <h3 class="text-xl font-semibold mb-4">Ringkasan Pesanan</h3>
                                    <div class="space-y-3">
                                        <div class="flex justify-between">
                                            <span>Subtotal</span>
                                            <span class="font-medium">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Biaya Pengiriman</span>
                                            <span class="font-medium">Gratis</span> </div>
                                        <div class="border-t border-gray-200 pt-4 mt-4">
                                            <div class="flex justify-between text-xl font-bold">
                                                <span>Total</span>
                                                <span>Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <x-primary-button wire:click="checkout" wire:loading.attr="disabled" class="w-full justify-center mt-6 text-base py-3">
    
    <span wire:loading.remove wire:target="checkout">
        Lanjut ke Checkout
    </span>
    
    <span wire:loading wire:target="checkout">
        Memproses...
    </span>

</x-primary-button>
                                </div>
                            </div>

                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</div>