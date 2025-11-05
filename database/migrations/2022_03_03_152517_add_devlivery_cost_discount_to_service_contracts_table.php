<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDevliveryCostDiscountToServiceContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
            $table->decimal('delivery_cost_discount_percent', 5, 2)->default(0);
            $table->decimal('delivery_cost_discount', 16, 2)->default(0);
            $table->decimal('delivery_cost_extra', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('service_contracts', function (Blueprint $table) {
            $table->dropColumn('delivery_cost_discount_percent', 5, 2);
            $table->dropColumn('delivery_cost_discount', 16, 2);
            $table->dropColumn('delivery_cost_extra', 16, 2);
        });
    }
}
