<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pesanan_id')
                ->unique()
                ->constrained('pesanans')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('metode')->nullable();
            $table->string('referensi_gateway')->nullable()->unique();
            $table->decimal('jumlah', 12, 2);
            $table->string('status')->default('pending');
            $table->dateTime('waktu_bayar')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};