<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnMarketEmployeePlansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('market_employee_plans', function (Blueprint $table) {
            $table->integer('product_order_quantity')->nullable()->change();
            $table->integer('product_order_quantity_value')->nullable()->change();
            $table->integer('service_order_quantity')->nullable()->change();
            $table->integer('service_order_quantity_value')->nullable()->change();
            $table->integer('total_order_quantity')->nullable()->change();
            $table->integer('total_order_quantity_value')->nullable()->change();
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
