<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_import_result_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->bigInteger('product_id');
            $table->tinyInteger('type');
            $table->string('model_name')->nullable();
            $table->bigInteger('model_id')->nullable();
            $table->float('qty')->default(0);
            $table->float('delivery_qty')->default(0);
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
        Schema::dropIfExists('wr_import_result_items');
    }
}
