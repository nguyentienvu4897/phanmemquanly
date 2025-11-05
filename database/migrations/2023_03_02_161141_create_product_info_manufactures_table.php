<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductInfoManufacturesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pi_manufactures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->tinyInteger('status');
            $table->string('name');
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by')->nullable();
            $table->string('code')->nullable();
            $table->integer('buyer_id')->nullable();
            $table->integer('deputy_id')->nullable();
            $table->tinyInteger('has_vat');
            $table->integer('represent_id')->nullable();
            $table->double('since_delivery_time',8,2)->nullable();
            $table->double('since_approved_time',8,2)->nullable();
            $table->double('since_PO_time',8,2)->nullable();
            $table->double('since_PI_time',8,2)->nullable();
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
        Schema::dropIfExists('manufacture2');
    }
}
