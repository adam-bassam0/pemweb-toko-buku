<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pesanan')) {
            return;
        }

        Schema::create('pesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')
                ->restrictOnDelete()->cascadeOnUpdate();
            $table->decimal('total', 12, 0)->default(0);
            $table->enum('status', ['pending', 'dibayar', 'dikirim', 'selesai', 'batal'])
                ->default('pending');
            $table->timestamp('created_at')->useCurrent();

            $table->index('user_id', 'idx_pesanan_user');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
