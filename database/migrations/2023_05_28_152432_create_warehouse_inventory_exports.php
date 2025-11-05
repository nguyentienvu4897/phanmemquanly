<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWarehouseInventoryExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('warehouse_inventory_exports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->bigInteger('self_inventory_id');
            $table->bigInteger('warehouse_id');
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->text('attachments')->nullable();
            $table->timestamps();
        });

        Schema::create('warehouse_inventory_export_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('self_inventory_result_id');
            $table->bigInteger('product_id');
            $table->string('product_code');
            $table->string('product_name');
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->bigInteger('position_id');
            $table->bigInteger('import_lot_id');
            $table->float('qty', 12, 2)->default(0);
            $table->float('price', 16, 2)->default(0);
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
        Schema::dropIfExists('warehouse_inventory_exports');
        Schema::dropIfExists('warehouse_inventory_export_details');
    }
}
