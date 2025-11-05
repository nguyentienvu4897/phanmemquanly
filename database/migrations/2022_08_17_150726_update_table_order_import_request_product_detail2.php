<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestProductDetail2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->dropForeign('oirpd_bcpd');
            $table->dropColumn('contract_detail_id');
            $table->bigInteger('contract_detail2_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->dropColumn('contract_detail2_id');
            $table->unsignedBigInteger('contract_detail_id')->nullable();
            $table->foreign('contract_detail_id', 'oirpd_bcpd')->references('id')->on('buy_contract_product_detail2');
        });
    }
}
