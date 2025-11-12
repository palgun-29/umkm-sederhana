<div>
    {{-- Slot Header (Asumsi Anda menggunakan layouts.app) --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Checkout') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                {{-- Kolom Kiri: Metode Pembayaran & Detail --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-8">
                    
                    <!-- Notifikasi Error Stok, dll. -->
                    @if (session('error'))
                        <div class="mb-6 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Opsi Metode Pembayaran -->
                    <h3 class="text-2xl font-semibold text-gray-900 mb-6">Metode Pembayaran</h3>
                    <div class="space-y-4">
                        
                        {{-- Opsi 1: Bank Transfer --}}
                        <label for="payment_bank_transfer" 
                               class="flex items-center p-5 border rounded-lg cursor-pointer transition-all duration-200"
                               :class="{ 'border-blue-600 bg-blue-50 ring-2 ring-blue-300': $wire.paymentMethod === 'bank_transfer' }">
                            <input type="radio" id="payment_bank_transfer" value="bank_transfer" wire:model.live="paymentMethod" class="form-radio h-5 w-5 text-blue-600 focus:ring-blue-500">
                            <span class="ml-4 flex flex-col">
                                <span class="font-semibold text-lg text-gray-900">Bank Transfer (Manual)</span>
                                <span class="text-sm text-gray-600">Instruksi pembayaran akan muncul setelah checkout.</span>
                            </span>
                        </label>

                        {{-- Opsi 2: COD --}}
                        <label for="payment_cod" 
                               class="flex items-center p-5 border rounded-lg cursor-pointer transition-all duration-200"
                               :class="{ 'border-blue-600 bg-blue-50 ring-2 ring-blue-300': $wire.paymentMethod === 'cod' }">
                            <input type="radio" id="payment_cod" value="cod" wire:model.live="paymentMethod" class="form-radio h-5 w-5 text-blue-600 focus:ring-blue-500">
                            <span class="ml-4 flex flex-col">
                                <span class="font-semibold text-lg text-gray-900">Cash on Delivery (COD)</span>
                                <span class="text-sm text-gray-600">Bayar di tempat saat kurir tiba.</span>
                            </span>
                        </label>
                    </div>

                    {{-- Tampilkan error validasi --}}
                    @error('paymentMethod')
                        <p class="text-red-600 text-sm mt-3">{{ $message }}</p>
                    @enderror

                    {{-- Tombol Aksi --}}
                    <div class="mt-8">
                        <button wire:click="processPayment"
                                wire:loading.attr="disabled"
                                wire:target="processPayment"
                                class="w-full bg-blue-600 text-white font-bold py-4 px-6 rounded-lg shadow-md hover:bg-blue-700 transition-colors duration-300 ease-in-out text-lg flex items-center justify-center disabled:opacity-50">
                            
                            {{-- Indikator Loading --}}
                            <svg wire:loading wire:target="processPayment" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                              <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            
                            <span wire:loading.remove wire:target="processPayment">
                                Buat Pesanan
                            </span>
                            <span wire:loading wire:target="processPayment">
                                Memproses...
                            </span>
                        </button>
                    </div>

                </div>

                {{-- Kolom Kanan: Ringkasan Pesanan --}}
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 md:p-8 h-fit">
                    <h3 class="text-2xl font-semibold text-gray-900 border-b pb-4 mb-6">Ringkasan Pesanan</h3>
                    
                    <div class="space-y-4 mb-6">
                        @forelse ($this->cartItems as $item)
                            @if ($item->product)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center">
                                        <img src="{{ $item->product->image_url ?? 'https://placehold.co/64x64/e2e8f0/adb5bd?text=Img' }}" alt="{{ $item->product->name }}" class="w-16 h-16 rounded-lg object-cover mr-4">
                                        <div>
                                            <h4 class="font-semibold text-gray-800">{{ $item->product->name }}</h4>
                                            <p class="text-sm text-gray-600">Qty: {{ $item->quantity }}</p>
                                        </div>
                                    </div>
                                    <span class="font-semibold text-gray-800">Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        @empty
                            <p class="text-gray-600">Keranjang Anda kosong.</p>
                        @endforelse
                    </div>

                    <div class="border-t pt-6 space-y-3">
                        <div class="flex justify-between text-lg">
                            <span class="text-gray-700">Subtotal</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-lg">
                            <span class="text-gray-700">Biaya Kirim</span>
                            <span class="font-semibold text-gray-900">Gratis</span> {{-- Hardcoded --}}
                        </div>
                        <div class="flex justify-between text-2xl font-bold text-gray-900 pt-3 border-t mt-3">
                            <span>Total</span>
                            <span>Rp {{ number_format($this->subtotal, 0, ',', '.') }}</span>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>