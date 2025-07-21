<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappStoreOrderProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_store_order_products', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('whatsapp_store_id'); // FK to whatsapp_stores
            $table->unsignedBigInteger('product_id');        // FK to whatsapp_store_products

            $table->string('order_id')->unique();            // Like ZNGJZ3ST
            $table->string('name');                          // Store/Buyer Name
            $table->string('phone');                         // +880...
            $table->enum('status', ['Pending', 'Delivered', 'Cancelled'])->default('Pending');
            $table->date('order_date');                      // e.g., Jul 21 2025

            $table->timestamps();

            // Foreign Keys
            $table->foreign('whatsapp_store_id')->references('id')->on('whatsapp_stores')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('whatsapp_store_products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whatsapp_store_order_products');
    }
}
