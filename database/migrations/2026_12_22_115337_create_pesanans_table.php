<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pesanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('judul');
            $table->string('pelanggan');
            $table->string('status')->default('baru');
            $table->unsignedBigInteger('uang_masuk')->default(0);
            $table->unsignedBigInteger('pajak_mbizz')->default(0);
            $table->unsignedBigInteger('mbizz')->default(0);
            $table->decimal('persen_pajak', 5, 2)->default(11.5);
            $table->decimal('persen_fee', 5, 2)->default(10);
            $table->timestamps();
        });

        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pesanan_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('uraian');
            $table->string('kategori');
            $table->unsignedInteger('qty');
            $table->unsignedBigInteger('harga');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
        Schema::dropIfExists('pesanans');
    }
};