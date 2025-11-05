<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryProductChecksheetIndexDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_product_checksheet_index_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ispcid_ispci')->references('id')->on('install_summary_product_checksheet_indexes');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id', 'ispcid_is')->references('id')->on('install_summaries');

            $table->string('content');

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
        Schema::dropIfExists('install_summary_product_checksheet_index_details');
    }
}
