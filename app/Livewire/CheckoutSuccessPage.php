<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title; // <-- 1. Tambahkan ini

/**
 * Komponen ini HANYA untuk menampilkan halaman "Terima Kasih"
 * setelah checkout berhasil.
 */
#[Layout('layouts.app')]
#[Title('Pembayaran Berhasil - Toko Anda')] // <-- 2. Tambahkan ini
class CheckoutSuccessPage extends Component
{
    /**
     * Render tampilan halaman sukses.
     */
    public function render()
    {
        // 3. Hapus .title() dari sini
        return view('livewire.checkout-success-page');
    }
}

