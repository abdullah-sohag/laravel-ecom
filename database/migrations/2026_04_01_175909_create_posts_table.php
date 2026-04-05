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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('uuid')->unique();
            $table->bigInteger('user_id')->unsigned();
            $table->bigInteger('postcategory_id')->unsigned()->nullable();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('photo')->nullable();
            $table->longText('content');
            $table->text('excerpt');
            $table->boolean('is_active')->default(true);
            $table->boolean('pin')->default(false);
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('postcategory_id')->references('id')->on('postcategories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
