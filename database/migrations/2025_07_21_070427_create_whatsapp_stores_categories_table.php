<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappStoresCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_stores_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('whatsapp_store_id');
            $table->string('name');
            $table->string('img')->nullable();
            $table->timestamps();

            $table->foreign('whatsapp_store_id')
                ->references('id')
                ->on('whatsapp_stores')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whatsapp_stores_categories');
    }
}
