<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryHasInstallPlans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_has_install_plans', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id')->references('id')->on('install_summaries');
            $table->unsignedBigInteger('install_plan_id');
            $table->foreign('install_plan_id')->references('id')->on('install_plans');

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
        Schema::dropIfExists('install_summary_has_install_plans');
    }
}
