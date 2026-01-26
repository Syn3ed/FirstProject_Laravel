<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('url_image'); 
        $table->string('title'); 
        $table->float('price'); 
        $table->unsignedBigInteger('id_category'); 
        $table->float('rate'); 
        $table->integer('count'); 
        $table->timestamps();
        $table->softDeletes();
        
        $table->index('id_category');

        $table->foreign('id_category')
              ->references('id')
              ->on('categories')
              ->onDelete('cascade'); 
              
      
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
