<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTransaksiTable extends Migration
{
    public function up()
    {
        Schema::create('transaksi', function (Blueprint $table) {
    $table->id();
    $table->foreignId('pelanggan_id')
      ->constrained('pelanggan')
      ->cascadeOnDelete();
    $table->string('nama_produk'); 
    $table->integer('harga');
    $table->integer('qty');
    $table->integer('total');
    $table->timestamps();
});

    }

    public function down()
    {
        Schema::dropIfExists('transaksi');
    }
}