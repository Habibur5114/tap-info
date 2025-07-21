<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVcardBusinessHoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vcard_business_hours', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('vcard_id');
            $table->unsignedInteger('user_id');

            $table->integer('monday_status')->comment('1=open,0=close')->default(0);
            $table->string('monday_start')->nullable();
            $table->string('monday_end')->nullable();
            
            $table->integer('tuesday_status')->comment('1=open,0=close')->default(0);
            $table->string('tuesday_start')->nullable();
            $table->string('tuesday_end')->nullable();
            
            $table->integer('wednesday_status')->comment('1=open,0=close')->default(0);
            $table->string('wednesday_start')->nullable();
            $table->string('wednesday_end')->nullable();
            
            $table->integer('thursday_status')->comment('1=open,0=close')->default(0);
            $table->string('thursday_start')->nullable();
            $table->string('thursday_end')->nullable();
            
            $table->integer('friday_status')->comment('1=open,0=close')->default(0);
            $table->string('friday_start')->nullable();
            $table->string('friday_end')->nullable();
            
            $table->integer('saturday_status')->comment('1=open,0=close')->default(0);
            $table->string('saturday_start')->nullable();
            $table->string('saturday_end')->nullable();

            $table->integer('sunday_status')->comment('1=open,0=close')->default(0);
            $table->string('sunday_start')->nullable();
            $table->string('sunday_end')->nullable();

            $table->tinyInteger('is_active')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('vcard_business_hours');
    }
}
