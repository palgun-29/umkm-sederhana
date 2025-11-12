<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Transaction; // <-- Impor
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class TransactionManager extends Component
{
    use WithPagination;

    public function render()
    {
        // Ambil transaksi, urutkan dari terbaru, dan ambil data 'user'-nya
        $transactions = Transaction::with('user') // Eager loading 'user'
            ->latest()
            ->paginate(15);

        return view('livewire.admin.transaction-manager', [
            'transactions' => $transactions
        ]);
    }

    // Fungsi untuk "Mengelola" (mengubah status)
    public function updateStatus($transactionId, $status)
    {
        // Validasi status
        if (!in_array($status, ['pending', 'completed', 'cancelled'])) {
            return;
        }

        $transaction = Transaction::find($transactionId);
        if ($transaction) {
            $transaction->status = $status;
            $transaction->save();
            session()->flash('success', 'Status transaksi berhasil diupdate.');
        }
    }
}