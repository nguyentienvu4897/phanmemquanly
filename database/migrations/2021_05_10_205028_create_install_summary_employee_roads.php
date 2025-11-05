<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryEmployeeRoads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_employee_roads', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'iser_ise')->references('id')->on('install_summary_employees');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id', 'iser_is')->references('id')->on('install_summaries');

            $table->boolean('manual_input');

            $table->unsignedBigInteger('road_id')->nullable();
            $table->foreign('road_id', 'iser_r')->references('id')->on('roads');

            $table->string('road_name');

            $table->unsignedBigInteger('transport_type_id');
            $table->foreign('transport_type_id', 'iser_tt')->references('id')->on('transport_types');

            $table->decimal('hour', 10, 2)->nullable();

            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();

            $table->boolean('has_ticket');

            $table->decimal('ticket_price', 16, 2)->nullable();
            $table->decimal('real_price', 16, 2);
            $table->string('note')->nullable();

            $table->boolean('has_back');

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
        Schema::dropIfExists('install_summary_employee_roads');
    }
}
