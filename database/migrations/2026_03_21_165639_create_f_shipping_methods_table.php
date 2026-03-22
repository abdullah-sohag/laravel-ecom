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
        Schema::create('f_shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->decimal('charge')->default(0);
            $table->decimal('cart_amount')->default(0);
            $table->boolean('qty')->default(0);
            $table->boolean('is_weight_class')->default(1);
            $table->bigInteger('state_id')->unsigned()->unique();
            $table->timestamps();
            $table->foreign('state_id')->references('id')->on('service_country_states')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('f_shipping_methods');
    }
};
