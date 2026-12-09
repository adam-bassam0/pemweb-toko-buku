<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pembayaran')) {
            return;
        }

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->unique('uq_pembayaran_pesanan')
                ->constrained('pesanan')->cascadeOnDelete()->cascadeOnUpdate();
            $table->enum('metode', ['qris', 'transfer']);
            $table->decimal('jumlah', 12, 0)->default(0);
            $table->enum('status', ['menunggu', 'lunas', 'gagal'])->default('menunggu');
            $table->string('kode_bayar', 40)->unique('uq_pembayaran_kode');
            $table->string('bukti', 255)->nullable();
            $table->dateTime('dibayar_pada')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
