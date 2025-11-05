<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotaionExtendProductServiceItem extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_extend_product_service_items', function (Blueprint $table) {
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
        Schema::table('wr_service_quotation_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('wr_service_quotation_id');
        });
    }
}
