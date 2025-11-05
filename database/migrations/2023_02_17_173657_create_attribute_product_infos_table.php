<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttributeProductInfosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attribute_product_infos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('product_info_id');
            $table->integer('attribute_id');
            $table->integer('unittech_id');
            $table->string('value');
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->tinyInteger('need_print');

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
        Schema::dropIfExists('attribute_product_infos');
    }
}
