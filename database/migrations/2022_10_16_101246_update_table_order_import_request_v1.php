<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->bigInteger('warehouse_id');
            $table->bigInteger('invoice2_id');
            $table->dateTime('invoice2_date');
            $table->string('invoice2_code');
            $table->float('sum_supplier_cost', 16, 2)->default(0);
            $table->float('sum_foreign_cost_with_tax', 16, 2)->default(0);
            $table->bigInteger('currency_id');
            $table->bigInteger('buy_contract2_id');
            $table->string('buy_contract2_code');

            $table->dropColumn('currency');
            $table->dropColumn('environment_tax');
            $table->dropColumn('vat_percent');
            $table->dropColumn('supplier_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->string('currency');
            $table->float('environment_tax');
            $table->float('vat_percent');
            $table->bigInteger('supplier_id');

            $table->dropColumn('currency_id');
            $table->dropColumn('sum_foreign_cost_with_tax');
            $table->dropColumn('sum_supplier_cost');
            $table->dropColumn('invoice2_code');
            $table->dropColumn('invoice2_date');
            $table->dropColumn('invoice2_id');
            $table->dropColumn('warehouse_id');
            $table->dropColumn('buy_contract2_id');
            $table->dropColumn('buy_contract2_code');
        });
    }
}
