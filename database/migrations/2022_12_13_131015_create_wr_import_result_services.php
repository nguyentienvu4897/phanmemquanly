<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrImportResultServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_import_result_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_import_result_id');
            $table->bigInteger('service_id')->nullable();
            $table->string('service_name');
            $table->bigInteger('product_id')->nullable();
            $table->tinyInteger('type');
            $table->string('serial')->nullable();
            $table->float('price', 16, 2)->default(0);
            $table->string('note')->nullable();
            $table->text('attachment')->nullable();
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
        Schema::dropIfExists('wr_import_result_services');
    }
}
