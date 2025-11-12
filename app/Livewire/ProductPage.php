<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\CartItem;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class ProductPage extends Component
{
    public function render()
    {
        return view('livewire.product-page', [
            'products' => Product::where('stock', '>', 0)->latest()->paginate(12)
        ]);
    }

    public function addToCart($productId)
    {
        if (!auth()->check()) {
            // Arahkan ke login, wire:navigate (LW3)
            return $this->redirect(route('login'), navigate: true);
        }

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('product_id', $productId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'product_id' => $productId,
                'quantity' => 1
            ]);
        }

        // Kirim event (LW3)
        $this->dispatch('cart-updated');

        session()->flash('success', 'Produk ditambahkan ke keranjang.');
    }
}