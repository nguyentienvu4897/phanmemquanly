<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWrAssignTasks extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_assign_tasks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_contract_id');
            $table->string('code')->unique();
            $table->bigInteger('customer_id');
            $table->string('customer_name');
            $table->bigInteger('customer_contact_id');
            $table->string('customer_contact_name');
            $table->string('customer_mobile');
            $table->bigInteger('shift_id')->nullable();
            $table->string('wr_address')->nullable();
            $table->dateTime('expected_start_time');
            $table->dateTime('expected_end_time');
            $table->float('sum_amount_rate_effort')->default(0);
            $table->integer('status');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');

            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();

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
        Schema::dropIfExists('wr_assign_tasks');
    }
}
