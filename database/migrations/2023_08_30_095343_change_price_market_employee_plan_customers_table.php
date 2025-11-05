<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangePriceMarketEmployeePlanCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('market_employee_plan_customers', function (Blueprint $table) {
            $table->decimal('product_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('product_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('service_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('service_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('total_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('total_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('b_product_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_product_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('b_service_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_service_order_quantity_value', 16, 2)->nullable()->change();
            $table->decimal('b_total_order_quantity', 16, 2)->nullable()->change();
            $table->decimal('b_total_order_quantity_value', 16, 2)->nullable()->change();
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
