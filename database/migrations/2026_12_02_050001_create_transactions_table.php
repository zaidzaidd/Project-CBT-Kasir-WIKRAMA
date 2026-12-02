<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_transaksi')->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kasir_name');
            $table->string('metode_pembayaran')->default('Cash');
            $table->string('kategori_pelanggan')->default('Siswa / Guru / Tamu');
            $table->decimal('subtotal', 12, 2);
            $table->decimal('pajak', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->decimal('uang_diterima', 12, 2);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
