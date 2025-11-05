<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseReimportTabs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_reimport_tabs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('firm_contract_id');
            $table->bigInteger('firm_contract_tab_id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('warehouse_reimport_tab_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('warehouse_reimport_id');
            $table->bigInteger('firm_contract_id');
            $table->bigInteger('firm_contract_tab_id');
            $table->bigInteger('product_id');
            $table->bigInteger('firm_contract_tab_combo_product_id')->nullable();
            $table->bigInteger('unit_id')->nullable();
            $table->float('qty', 12, 2)->default(0);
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
        Schema::dropIfExists('warehouse_reimport_tabs');
        Schema::dropIfExists('warehouse_reimport_tab_products');
    }
}
