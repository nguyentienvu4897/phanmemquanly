<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAccountingInventories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('accounting_inventories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->dateTime('inventory_date')->nullable();
            $table->unsignedBigInteger('warehouse_id')->nullable();
            $table->string('note')->nullable();
            $table->tinyInteger('status');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('company_id');
            $table->unsignedBigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('accounting_inventory_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('accounting_inventory_id');
            $table->unsignedBigInteger('product_id');
            $table->string('product_code');
            $table->string('product_name');
            $table->unsignedBigInteger('unit_id');
            $table->string('unit_name');
            $table->unsignedBigInteger('model_id');
            $table->string('model_name');
            $table->float('qty', 16, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('accounting_inventory_product_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('accounting_inventory_id');
            $table->unsignedBigInteger('accounting_inventory_product_id');
            $table->unsignedBigInteger('accounting_warehouse_id');
            $table->float('qty', 16, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('accounting_inventory_product_positions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('accounting_inventory_id');
            $table->unsignedBigInteger('accounting_inventory_product_id');
            $table->unsignedBigInteger('position_id');
            $table->float('qty', 16, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('accounting_inventory_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('accounting_inventory_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_code');
            $table->string('employee_name');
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
        Schema::dropIfExists('accounting_inventories');
        Schema::dropIfExists('accounting_inventory_products');
        Schema::dropIfExists('accounting_inventory_product_warehouses');
        Schema::dropIfExists('accounting_inventory_product_positions');
        Schema::dropIfExists('accounting_inventory_employees');
    }
}
