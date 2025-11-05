<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseImportTabsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_import_tabs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_contract_tab_id');
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('warehouse_import_tab_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id');
            $table->unsignedBigInteger('warehouse_import_id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->unsignedBigInteger('firm_contract_tab_id');
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('firm_contract_tab_combo_product_id')->nullable();
            $table->unsignedBigInteger('unit_id')->nullable();
            $table->decimal('qty', 10)->default(0);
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
        Schema::dropIfExists('warehouse_import_tabs');
        Schema::dropIfExists('warehouse_import_tab_products');
    }
}
