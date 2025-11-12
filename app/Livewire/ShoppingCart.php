<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed; // <-- Atribut Computed (LW3)

#[Layout('layouts.app')]
class ShoppingCart extends Component
{
    // Properti computed (LW3), di-cache cerdas
    #[Computed]
    public function cartItems()
    {
        return CartItem::where('user_id', auth()->id())
            ->with('product')
            ->get();
    }

    #[Computed]
    public function subtotal()
    {
        return $this->cartItems->sum(function ($item) {
            // Pastikan produk ada sebelum menghitung
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });
    }

    public function removeItem($cartId)
    {
        CartItem::find($cartId)->delete();
        $this->dispatch('cart-updated'); // Update counter
        // Properti computed akan update otomatis
    }

    public function incrementQuantity($cartId)
    {
        $item = CartItem::find($cartId);
        $item->increment('quantity');
    }

    public function decrementQuantity($cartId)
    {
        $item = CartItem::find($cartId);
        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $this->removeItem($cartId);
        }
    }

    public function checkout()
    {
        // Cek jika keranjang kosong
        if ($this->cartItems->isEmpty()) {
            session()->flash('error', 'Keranjang Anda kosong.');
            return;
        }

        // Arahkan ke halaman checkout (form pembayaran) baru
        $this->redirect(route('checkout.index'), navigate: true);
    }

    public function render()
    {
        return view('livewire.shopping-cart');
    }

}