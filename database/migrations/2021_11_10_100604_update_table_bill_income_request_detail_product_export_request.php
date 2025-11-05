<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillIncomeRequestDetailProductExportRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_income_request_detail_product_export_requests', function (Blueprint $table) {
            $table->float('allocated_value_exchange', 16, 2)->comment('so tien thu quy doi');
            $table->float('sum_amount_allocated_after_vat', 16, 2)->comment('gia tri phieu xuat hang');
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
            $table->dropColumn('allocated_value_exchange');
            $table->dropColumn('sum_amount_allocated_after_vat');
        });
    }
}
