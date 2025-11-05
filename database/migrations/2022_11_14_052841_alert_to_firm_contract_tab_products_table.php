<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertToFirmContractTabProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_contract_tab_products', function (Blueprint $table) {
            $table->renameColumn('contract_codes', 'group_name');
            $table->unsignedBigInteger('root_firm_contract_tab_id')->nullable()->after('root_firm_contract_id');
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
            $table->renameColumn('group_name', 'contract_codes');
            $table->dropColumn('root_firm_contract_tab_id');
        });
    }
}
