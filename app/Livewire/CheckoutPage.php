<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.app')]
class CheckoutPage extends Component
{
    // --- PROPERTI BARU ---
    #[Validate('required', message: 'Silakan pilih metode pembayaran.')]
    #[Validate('in:cod,bank_transfer', message: 'Metode pembayaran tidak valid.')]
    public $paymentMethod = ''; // Untuk menyimpan pilihan user

    // Properti ini akan mengambil data keranjang
    #[Computed]
    public function cartItems()
    {
        return CartItem::where('user_id', auth()->id())->with('product')->get();
    }

    // Properti ini menghitung subtotal
    #[Computed]
    public function subtotal()
    {
        return $this->cartItems->sum(function ($item) {
            return $item->product ? ($item->product->price * $item->quantity) : 0;
        });
    }

    /**
     * Logika utama untuk memproses pesanan
     * Dijalankan saat tombol "Bayar Sekarang" diklik.
     */
    public function processPayment()
    {
        // --- BARU: Validasi input metode pembayaran ---
        $this->validate();

        // Redirect jika keranjang kosong
        if ($this->cartItems->isEmpty()) {
            return $this->redirect(route('cart.index'), navigate: true);
        }

        // --- BARU: Tentukan status berdasarkan metode pembayaran ---
        $status = 'pending'; // Default status
        if ($this->paymentMethod == 'cod') {
            $status = 'processing'; // COD bisa langsung 'processing'
        } elseif ($this->paymentMethod == 'bank_transfer') {
            $status = 'pending'; // Bank transfer menunggu bukti pembayaran
        }

        try {
            // Memulai transaksi database
            DB::transaction(function () use ($status) { // Kirim $status ke dalam closure

                // 1. Cek Stok
                foreach ($this->cartItems as $item) {
                    $product = Product::find($item->product_id);
                    if (!$product || $product->stock < $item->quantity) {
                        throw new \Exception('Stok produk ' . ($product->name ?? 'N/A') . ' tidak mencukupi.');
                    }
                }

                // 2. Buat Transaksi (Order) - (DIMODIFIKASI)
                $transaction = Transaction::create([
                    'user_id' => auth()->id(),
                    'total_price' => $this->subtotal,
                    'status' => $status, // <-- Menggunakan status dinamis
                    'payment_method' => $this->paymentMethod, // <-- Menyimpan metode pembayaran
                ]);

                // 3. Pindahkan item keranjang ke Detail Transaksi & Kurangi Stok
                foreach ($this->cartItems as $item) {
                    TransactionDetail::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item->product_id,
                        'quantity' => $item->quantity,
                        'price' => $item->product->price,
                    ]);
                    // Kurangi stok produk
                    Product::find($item->product_id)->decrement('stock', $item->quantity);
                }

                // 4. Kosongkan Keranjang Belanja
                CartItem::where('user_id', auth()->id())->delete();
            });

        } catch (\Exception $e) {
            // Jika ada error (Stok habis, dll)
            session()->flash('error', $e->getMessage());
            return;
        }

        // 5. Update counter, siapkan notifikasi, & Redirect
        $this->dispatch('cart-updated');

        // [SAMA] Arahkan ke halaman checkout.success
        // Anda bisa tambahkan logic di halaman sukses untuk menampilkan instruksi
        // pembayaran yang berbeda berdasarkan ID transaksi.
        return $this->redirect(route('checkout.success'), navigate: true);
    }

    /**
     * Render tampilan
     */
    public function render()
    {
        // Jika user entah bagaimana sampai ke halaman ini dengan keranjang kosong,
        // kembalikan mereka ke halaman utama.
        if ($this->cartItems->isEmpty() && !$this->paymentMethod) { // Cek agar tidak redirect saat validasi gagal
            return $this->redirect(route('home'), navigate: true);
        }

        return view('livewire.checkout-page');
    }
}