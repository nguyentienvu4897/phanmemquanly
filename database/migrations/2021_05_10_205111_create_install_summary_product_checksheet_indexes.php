<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInstallSummaryProductChecksheetIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('install_summary_product_checksheet_indexes', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ispci_isp')->references('id')->on('install_summary_products');

            $table->unsignedBigInteger('install_summary_id');
            $table->foreign('install_summary_id', 'ispci_is')->references('id')->on('install_summaries');

            $table->date('checked_date')->nullable();
            $table->text('product_attributes')->nullable();
            $table->string('seri')->nullable();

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
        Schema::dropIfExists('install_summary_product_checksheet_indexes');
    }
}
