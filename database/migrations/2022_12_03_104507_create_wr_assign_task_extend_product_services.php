<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignTaskExtendProductServices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_task_extend_product_services', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_assign_task_extend_product_id');
            $table->bigInteger('wr_assign_task_id');
            $table->bigInteger('level_id');
            $table->string('level_name');
            $table->bigInteger('service_id');
            $table->string('service_name');
            $table->integer('qty')->default();
            $table->float('rate_effort')->default(0);
            $table->string('note')->nullable();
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
        Schema::dropIfExists('wr_assign_task_extend_product_services');
    }
}
