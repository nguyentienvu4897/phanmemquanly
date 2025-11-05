<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseExportRequestDetailAccountings extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_export_request_detail_accountings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('warehouse_export_request_detail_id')->default(0);
            $table->bigInteger('warehouse_export_request_id')->default(0);
            $table->bigInteger('accounting_warehouse_id')->default(0);
            $table->bigInteger('product_id')->default(0);
            $table->bigInteger('qty');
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
        Schema::dropIfExists('warehouse_export_request_detail_accountings');
    }
}
