<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestProductExportExportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_request_detail_product_export_requests', function (Blueprint $table) {
            $table->bigInteger('objectable_id');
            $table->string('objectable_code');
            $table->string('objectable_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_income_request_detail_product_export_requests', function (Blueprint $table) {
            $table->dropColumn('objectable_id');
            $table->dropColumn('objectable_code');
            $table->dropColumn('objectable_type');
        });
    }
}
