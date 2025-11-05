<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToServiceContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->decimal('value_before_discount', 16)->default(0)->after('name');
            $table->decimal('value_discount', 16)->default(0)->after('value_before_discount');
            $table->decimal('value_extra', 16)->default(0)->after('value_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contract_costs', function (Blueprint $table) {
            $table->dropColumn('value_before_discount');
            $table->dropColumn('value_discount');
            $table->dropColumn('value_extra');
        });
    }
}
