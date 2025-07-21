<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVcardQrsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vcard_qr', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');
            $table->integer('vcard_id');
            $table->string('color', 100)->nullable();
            $table->string('bg_color', 100)->nullable();
            $table->enum('style', ['square', 'dot', 'round'])->nullable(); // adjust enum values as needed
            $table->enum('eye_style', ['square','circle'])->nullable(); // adjust enum values as needed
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
        Schema::dropIfExists('vcard_qr');
    }
}
