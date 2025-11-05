<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertContractCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_costs', function (Blueprint $table) {
            $table->renameColumn('value', 'total_price');
            $table->renameColumn('value_before_discount', 'price');
            $table->dropColumn('value_after_discount');
            $table->decimal('coefficient_cost_price', 2)->default(0);
            $table->unsignedInteger('exported')->default(0);
            $table->boolean('revenue_calculation')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
