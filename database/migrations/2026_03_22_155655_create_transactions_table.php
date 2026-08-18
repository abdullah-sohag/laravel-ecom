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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->bigInteger('order_id')->unsigned();
            $table->enum('mode',['cod','ssl','paypal','binance','cod_pd']);
            $table->enum('status',['pending','approved','declined','refunded','fail'])->default('pending');
            $table->string('id_transaction')->nullable();
            $table->string('val_id')->nullable();
            $table->string('card_type')->nullable();
            $table->string('status_ssl')->nullable();
            $table->string('transaction_amount')->nullable();
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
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
