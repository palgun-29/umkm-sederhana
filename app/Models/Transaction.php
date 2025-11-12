<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory; // <-- 2. TAMBAHKAN INI

    protected $fillable = [
        'user_id',
        'total_price',
        'status',          // <-- Pastikan ini ada
        'payment_method',  // <-- TAMBAHKAN INI
    ];

    /**
     * Dapatkan user yang memiliki transaksi ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Dapatkan semua detail item untuk transaksi ini.
     */
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
