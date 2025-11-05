<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractProductsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->float('price_extra', 16, 2)->default(0);
            $table->float('price_after_extra', 16, 2)->default(0);
            $table->float('price_after_discount', 16, 2)->default(0);
            $table->float('amount_discount', 16, 2)->default(0);
            $table->float('amount_after_extra', 16, 2)->default(0);
            $table->float('amount_after_discount', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_products', function (Blueprint $table) {
            $table->dropColumn('price_extra');
            $table->dropColumn('price_after_extra');
            $table->dropColumn('price_after_discount');
            $table->dropColumn('amount_discount');
            $table->dropColumn('amount_after_extra');
            $table->dropColumn('amount_after_discount');
        });
    }
}
