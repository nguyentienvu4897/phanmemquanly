<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignTaskAssembles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_task_assembles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_assign_task_id');
            $table->bigInteger('product_id');
            $table->string('product_name')->nullable();
            $table->string('product_code')->nullable();
            $table->bigInteger('model_id');
            $table->string('model_name')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name')->nullable();
            $table->integer('qty')->default(0);
            $table->float('rate_effort')->default(0);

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
        Schema::dropIfExists('wr_assign_task_assembles');
    }
}
