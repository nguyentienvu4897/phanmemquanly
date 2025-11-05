<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldReturnedQtyToFirmContractTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->decimal('returned_qty', 10)->default(0)->after('exported_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('returned_qty');
        });
    }
}
