<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePromemberregTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pro_member_regs', function (Blueprint $table) {
            $table->id(); 

            $table->string('name');
            $table->string('email');
            $table->string('profession');
            $table->string('mobile');
            $table->string('state');
            $table->string('city');
            $table->string('address');
            $table->string('pincode');
            $table->string('gender');
            $table->date('birthdate');
            $table->integer('same_address');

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
        Schema::dropIfExists('pro_member_regs');
    }
}
