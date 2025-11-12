<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\CartItem;
use Livewire\Attributes\On; // <-- Atribut On (LW3)

class CartCounter extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    // Dengarkan event 'cart-updated'
    #[On('cart-updated')]
    public function updateCount()
    {
        if (auth()->check()) {
            $this->count = CartItem::where('user_id', auth()->id())->count();
        } else {
            $this->count = 0;
        }
    }

    public function render()
    {
        return view('livewire.cart-counter');
    }
}