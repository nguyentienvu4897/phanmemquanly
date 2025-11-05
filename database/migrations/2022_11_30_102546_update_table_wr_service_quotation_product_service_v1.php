<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceQuotationProductServiceV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_quotation_product_services', function (Blueprint $table) {
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('cost_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_quotation_product_services', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->bigInteger('cost_id')->change();
        });
    }
}
