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
        Schema::create('service_country_states', function (Blueprint $table) {
            $table->id();
            $table->string('state');
            $table->boolean('status')->default(true);
            $table->boolean('payShipping')->default(true);
            $table->boolean('cod')->default(true);
            $table->bigInteger('service_country_id')->unsigned();
            $table->timestamps();
            $table->foreign('service_country_id')->references('id')->on('service_countries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_country_states');
    }
};
