<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryOtherCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_other_costs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'isoc_is')->references('id')->on('install_summaries');

            $table->unsignedBigInteger('employee_id');
            $table->foreign('employee_id', 'isoc_e')->references('id')->on('employees');

            $table->unsignedBigInteger('cost_id');
            $table->foreign('cost_id', 'isoc_c')->references('id')->on('costs');

            $table->string('name');

            $table->date('created_date');

            $table->decimal('price', 16, 2);
            $table->decimal('qty', 10, 2);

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
        Schema::dropIfExists('install_summary_other_costs');
    }
}
