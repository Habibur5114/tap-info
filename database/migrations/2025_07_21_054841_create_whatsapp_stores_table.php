<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappStoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_stores', function (Blueprint $table) {
            $table->id();
            $table->string('alias')->unique();
            $table->string('store_name');
            $table->integer('user_id');
            $table->string('country_code');
            $table->string('whatsapp_number');
            $table->string('logo')->nullable();
            $table->text('address');
            $table->string('cover')->nullable();
            $table->boolean('newsletter_popup')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('whatsapp_stores');
    }
}
