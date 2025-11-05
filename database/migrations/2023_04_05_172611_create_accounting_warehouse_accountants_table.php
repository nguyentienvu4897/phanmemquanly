<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingWarehouseAccountantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_warehouse_accountants', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('accounting_warehouse_id');
            $table->foreign('accounting_warehouse_id')->references('id')->on('accounting_warehouses');

            $table->unsignedBigInteger('accountant_id');
            $table->foreign('accountant_id')->references('id')->on('employees');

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
        Schema::dropIfExists('accounting_warehouse_accountants');
    }
}
