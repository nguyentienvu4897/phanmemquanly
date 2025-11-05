<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddWarrantyWorkProductIdToWarrantyReportExternalProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warranty_report_external_products', function (Blueprint $table) {
            $table->unsignedBigInteger('warranty_work_product_id')->nullable();
            $table->foreign('warranty_work_product_id', 'wwpid1')->references('id')->on('warranty_work_products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warranty_report_external_products', function (Blueprint $table) {
            $table->dropForeign(['wwpid1']);
            $table->dropColumn('warranty_work_product_id');
        });
    }
}
