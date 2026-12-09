<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('detail_pesanan')) {
            return;
        }

        Schema::create('detail_pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained('pesanan')
                ->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignId('buku_id')->nullable()->constrained('buku')
                ->nullOnDelete()->cascadeOnUpdate();
            $table->string('judul', 150);
            $table->decimal('harga', 12, 0);
            $table->integer('jumlah');
            $table->decimal('subtotal', 12, 0);

            $table->index('pesanan_id', 'idx_detail_pesanan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_pesanan');
    }
};
