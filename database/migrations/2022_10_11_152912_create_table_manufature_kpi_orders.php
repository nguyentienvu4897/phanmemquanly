<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableManufatureKpiOrders extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_kpi_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('manufacture_id');
            $table->bigInteger('method');
            $table->float('date_contract')->nullable();
            $table->float('date_delivery_inland')->nullable();
            $table->float('date_delivery_foreign')->nullable();
            $table->float('date_expected_port')->nullable();
            $table->float('date_expected_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('manufacture_kpi_orders');
    }
}
