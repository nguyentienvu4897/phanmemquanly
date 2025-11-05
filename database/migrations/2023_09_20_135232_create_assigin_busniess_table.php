<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssiginBusniessTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_business', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('customer_id');
            $table->string('customer_name');
            $table->string('customer_code');
            $table->integer('contract_id');
            $table->string('contract_code');
            $table->string('contract_type');
            $table->string('job_note');
            $table->string('note')->nullable();
            $table->dateTime('from_time')->nullable();
            $table->dateTime('to_time')->nullable();
            $table->dateTime('time_to_go')->nullable();
            $table->time('timekeeping_begin_day')->nullable();
            $table->tinyInteger('full_timekeeper')->nullable();
            $table->tinyInteger('fixed_position')->nullable();
            $table->time('start_at')->nullable();
            $table->time('end_at')->nullable();
            $table->tinyInteger('has_time_check_in')->nullable();
            $table->tinyInteger('has_time_check_out')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by');
            $table->text('places')->nullable();
            $table->tinyInteger('business_type')->nullable();
            $table->tinyInteger('is_contractor')->nullable();
            $table->decimal('business_regulation_cost',16)->nullable();
            $table->integer('business_max_day')->nullable();
            $table->decimal('business_cost',16)->nullable();
            $table->integer('number_night')->nullable();
            $table->tinyInteger('has_invoice_stay')->nullable();
            $table->decimal('cost_regulation_stay', 16)->nullable();
            $table->decimal('cost_stay', 16)->nullable();
            $table->decimal('total_cost_trip', 16)->nullable();
            $table->decimal('total_cost_business', 16)->nullable();
            $table->decimal('total_cost_stay', 16)->nullable();
            $table->decimal('total_cost_other', 16)->nullable();
            $table->tinyInteger('status')->default(1);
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
        Schema::dropIfExists('assigin_busniess');
    }
}
