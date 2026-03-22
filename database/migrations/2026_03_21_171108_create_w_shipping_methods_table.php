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
        Schema::create('w_shipping_methods', function (Blueprint $table) {
            $table->id();
            $table->string('weight');
            $table->decimal('charge')->default(0);
            $table->bigInteger('state_id')->unsigned();
            $table->timestamps();
            $table->foreign('state_id')->references('id')->on('service_country_states')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('w_shipping_methods');
    }
};
