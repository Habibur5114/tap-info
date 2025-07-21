<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWhatsappStoreSeosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('whatsapp_store_seos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('whatsapp_store_id')->unique();
            $table->string('site_title')->nullable();
            $table->string('home_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('google_analytics')->nullable();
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
        Schema::dropIfExists('whatsapp_store_seos');
    }
}
