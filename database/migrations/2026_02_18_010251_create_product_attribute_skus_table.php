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
        Schema::create('product_attribute_skus', function (Blueprint $table) {
            $table->id();
            $table->string('value');
            $table->string('product_id');
            $table->bigInteger('sku_id')->unsigned();
            $table->bigInteger('product_attributes_id')->unsigned();
            $table->timestamps();
            $table->foreign('sku_id')->references('id')->on('skus')->onDelete('cascade');
            $table->foreign('product_attributes_id')->references('id')->on('product_attributes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attribute_skus');
    }
};
