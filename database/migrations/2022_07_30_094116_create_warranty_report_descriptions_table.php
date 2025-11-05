<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarrantyReportDescriptionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warranty_report_descriptions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('warranty_report_id')->nullable();
            $table->foreign('warranty_report_id')->references('id')->on('warranty_reports');
            $table->unsignedBigInteger('warranty_work_product_id')->nullable();
            $table->foreign('warranty_work_product_id', 'wwpid2')->references('id')->on('warranty_work_products');
            $table->unsignedBigInteger('device_error_id')->nullable();
            $table->foreign('device_error_id')->references('id')->on('device_errors');
            $table->text('description')->nullable();
            $table->text('description_problem')->nullable();
            $table->string('cause_analysis')->nullable();
            $table->string('how_to_fix')->nullable();
            $table->string('result')->nullable();
            $table->string('to_improve_and_prevent')->nullable();
            $table->string('recommendation')->nullable();
            $table->dateTime('execution_time_start')->nullable();
            $table->dateTime('execution_time_end')->nullable();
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
        Schema::dropIfExists('warranty_report_descriptions');
    }
}
