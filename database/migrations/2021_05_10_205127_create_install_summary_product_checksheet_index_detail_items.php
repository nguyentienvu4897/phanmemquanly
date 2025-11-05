<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryProductChecksheetIndexDetailItems extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_product_checksheet_index_detail_items', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ispcidi_ispcid')->references('id')->on('install_summary_product_checksheet_index_details');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id', 'ispcidi_is')->references('id')->on('install_summaries');

            $table->string('content');
            $table->integer('type');
            $table->string('value')->nullable();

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
        Schema::dropIfExists('install_summary_product_checksheet_index_detail_items');
    }
}
