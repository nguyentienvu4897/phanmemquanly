<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContract2GuaranteeV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->bigInteger('firm_warranty_confirm_item_id')->nullable()->after('buy_contract2_id');
            $table->string('firm_warranty_confirm_code')->nullable()->after('buy_contract2_id');
            $table->bigInteger('firm_warranty_confirm_id')->nullable()->after('buy_contract2_id');

            $table->bigInteger('method')->nullable();
            $table->bigInteger('group_end_port_id')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->float('guarantee')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('firm_warranty_confirm_item_id');
            $table->dropColumn('firm_warranty_confirm_code');
            $table->dropColumn('firm_warranty_confirm_id');

            $table->dropColumn('method');
            $table->dropColumn('group_end_port_id');
            $table->dropColumn('delivery_expected_time');
            $table->dropColumn('expected_time');
            $table->dropColumn('expected_port');
            $table->dropColumn('guarantee');
        });
    }
}
