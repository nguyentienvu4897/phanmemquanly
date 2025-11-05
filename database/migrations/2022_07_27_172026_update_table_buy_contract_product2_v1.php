<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContractProduct2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract_product2', function (Blueprint $table) {
            $table->float('discount_price', 16, 2)->default(0);
            $table->float('root_supplier_price', 16, 2)->default(0);
            $table->dateTime('expected_port')->nullable()->comment('dự kiến về cảng');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract_product2', function (Blueprint $table) {
            $table->dropColumn('discount_price');
            $table->dropColumn('root_supplier_price');
            $table->dropColumn('expected_port');
        });
    }
}
