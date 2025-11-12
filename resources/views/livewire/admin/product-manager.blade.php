<div> <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __(key: 'Manajemen Produk') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <x-primary-button wire:click="create()">
                        Tambah Produk Baru
                    </x-primary-button>

                    @if (session()->has('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                            <span class="block sm:inline">{{ session('success') }}</span>
                        </div>
                    @endif

                    @if ($isModalOpen)
                        <div class="fixed inset-0 z-50 overflow-auto bg-gray-500 bg-opacity-75 flex">
                            <div class="relative p-8 bg-white w-full max-w-md m-auto flex-col flex rounded-lg">
                                <form wire:submit="store">
                                    <h2 class="text-xl font-bold mb-4">{{ $productId ? 'Edit Produk' : 'Tambah Produk' }}</h2>

                                    <div class="mb-4">
                                        <x-input-label for="name" :value="__('Nama Produk')" />
                                        <x-text-input wire:model.live="name" id="name" class="block mt-1 w-full" type="text" />
                                        @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-4">
                                        <x-input-label for="price" :value="__('Harga')" />
                                        <x-text-input wire:model.live="price" id="price" class="block mt-1 w-full" type="number" step="0.01" />
                                        @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-4">
                                        <x-input-label for="stock" :value="__('Stok')" />
                                        <x-text-input wire:model.live="stock" id="stock" class="block mt-1 w-full" type="number" />
                                        @error('stock') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="mb-4">
                                        <x-input-label for="description" :value="__('Deskripsi')" />
                                        <textarea wire:model.live="description" id="description" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"></textarea>
                                        @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="flex justify-end">
                                        <x-secondary-button type="button" wire:click="closeModal()">
                                            Batal
                                        </x-secondary-button>
                                        <x-primary-button class="ml-3" type="submit">
                                            Simpan
                                        </x-primary-button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endif

                    <table class="min-w-full divide-y divide-gray-200 mt-6">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga</th>
                                <th class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                                <th class="px-6 py-3 bg-gray-50 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($products as $product)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $product->stock }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <x-primary-button wire:click="edit({{ $product->id }})">Edit</x-primary-button>
                                        <x-danger-button wire:click="delete({{ $product->id }})" wire:confirm="Anda yakin ingin menghapus produk ini?">Delete</x-danger-button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                        Belum ada produk.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $products->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

</div> ```