<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveryCostAskingRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_cost_asking_requests', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->string('code');
			$table->string('note')->nullable();
			$table->string('comment')->nullable();

			$table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
			$table->dateTime('approved_time')->nullable();
			$table->integer('status');

			$table->unsignedBigInteger('company_id');
            $table->foreign('company_id')->references('id')->on('companies');
			$table->unsignedBigInteger('department_id');
            $table->foreign('department_id')->references('id')->on('departments');

			$table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('delivery_cost_asking_requests');
    }
}
