<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableManufactureConfigEmployee extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_config_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('manufacture_id');
            $table->bigInteger('company_id');
            $table->bigInteger('buyer_id');
            $table->bigInteger('deputy_id');
            $table->bigInteger('represent_id');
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
        Schema::dropIfExists('manufacture_config_employees');
    }
}
