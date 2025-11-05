<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryAnnexProductCustomerDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_annex_product_customer_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('summary_annex_product_details');

            $table->unsignedBigInteger('detail_id');
            $table->foreign('detail_id')->references('id')->on('order_request_product_details');

            $table->string('customer_name');

            $table->integer('qty');
            $table->unsignedInteger('reduction');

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
        Schema::dropIfExists('summary_annex_product_customer_details');
    }
}
