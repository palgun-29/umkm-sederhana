<div x-data="{ layout: 'layouts.app' }"> <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pesanan Diterima') }} </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12 text-center text-gray-900">
                    <svg class="mx-auto h-16 w-16 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    
                    <h3 class="mt-4 text-2xl font-bold">Pesanan Anda Sudah Masuk! ✅</h3>
                    <p class="mt-2 text-gray-600">Terima kasih telah berbelanja. Pesanan Anda sedang kami proses.</p>
                    
                    <div class="mt-8">
                        <x-primary-button href="{{ route('home') }}" wire:navigate>
                            Kembali Belanja 🛍️
                        </x-primary-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>