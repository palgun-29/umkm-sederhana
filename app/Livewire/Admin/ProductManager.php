<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use Livewire\WithPagination;
use Livewire\Attributes\Layout; // <-- Atribut Layout (LW3)

#[Layout('layouts.app')] // <-- Tentukan layout di sini
class ProductManager extends Component
{
    use WithPagination;

    // Properti untuk form
    public $name, $description, $price, $stock;
    public $productId;
    public $isModalOpen = false;

    // Aturan validasi (LW3)
    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ];
    }

    public function render()
    {
        return view('livewire.admin.product-manager', [
            'products' => Product::latest()->paginate(10) // Urutkan terbaru
        ]);
    }

    public function create()
    {
        $this->resetForm();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetForm()
    {
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->stock = '';
        $this->productId = null;
        $this->resetValidation();
    }

    public function store()
    {
        $this->validate(); // Validasi data

        Product::updateOrCreate(
            ['id' => $this->productId],
            [
                'name' => $this->name,
                'description' => $this->description,
                'price' => $this->price,
                'stock' => $this->stock,
            ]
        );

        session()->flash('success', $this->productId ? 'Produk berhasil diupdate.' : 'Produk berhasil dibuat.');
        $this->closeModal();
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        Product::find($id)->delete();
        session()->flash('success', 'Produk berhasil dihapus.');
    }
}