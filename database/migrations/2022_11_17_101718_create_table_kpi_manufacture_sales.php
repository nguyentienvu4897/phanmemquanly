<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableKpiManufactureSales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manufacture_kpi_sales', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('manufacture_id');
            $table->bigInteger('company_id');
            $table->float('since_delivery_time')->default(0);
            $table->float('since_approved_time')->default(0);
            $table->float('since_PO_time')->default(0);
            $table->float('since_PI_time')->default(0);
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
        Schema::dropIfExists('manufacture_kpi_sales');
    }
}
