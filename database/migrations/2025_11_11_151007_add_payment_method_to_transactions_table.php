<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            // Tambahkan kolom untuk metode pembayaran
            $table->string('payment_method')->nullable()->after('total_price');

            // Ubah kolom status untuk menangani status baru (pending, processing, dll.)
            // 'completed' (sebelumnya) -> 'pending' (default baru)
            $table->string('status')->default('pending')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn('payment_method');
            // Kembalikan perubahan status jika perlu
            $table->string('status')->default('completed')->change();
        });
    }
};
