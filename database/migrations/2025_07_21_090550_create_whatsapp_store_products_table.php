<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappStoreProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_store_products', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('whatsapp_store_id'); // FK to whatsapp_stores
            $table->unsignedBigInteger('category_id'); // FK to whatsapp_stores_categories

            $table->string('name');
            $table->decimal('net_price', 10, 2)->nullable();
            $table->decimal('selling_price', 10, 2);
            $table->string('currency', 10)->default('BDT');
            $table->integer('total_stock');
            $table->integer('available_stock')->nullable();
            $table->text('description');
            $table->string('product_image')->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('whatsapp_store_id')->references('id')->on('whatsapp_stores')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('whatsapp_stores_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whatsapp_store_products');
    }
}
