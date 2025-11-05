<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotationProductServiceItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_product_items', function (Blueprint $table) {
            $table->bigInteger('wr_service_quotation_id')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotation_product_items', function (Blueprint $table) {
            $table->dropColumn('wr_service_quotation_id');
        });
    }
}
