<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSelfInventoryRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('self_inventory_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->date('inventory_date')->comment('ngay kiem ke');
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
            $table->text('attachments')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('self_inventory_request_has_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_id');
            $table->bigInteger('warehouse_id');
            $table->timestamps();
        });

        Schema::create('self_inventory_request_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->float('qty', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('self_inventory_request_product_accounting_warehouses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_id');
            $table->bigInteger('self_inventory_request_product_id');
            $table->bigInteger('accounting_warehouse_id');
            $table->float('qty', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('self_inventory_request_members', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('self_inventory_request_id');
            $table->bigInteger('employee_id');
            $table->bigInteger('department_id');
            $table->bigInteger('role_id');
            $table->string('role_name');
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
        Schema::dropIfExists('self_inventory_requests');
        Schema::dropIfExists('self_inventory_request_has_warehouses');
        Schema::dropIfExists('self_inventory_request_products');
        Schema::dropIfExists('self_inventory_request_product_accounting_warehouses');
        Schema::dropIfExists('self_inventory_request_members');
    }
}
