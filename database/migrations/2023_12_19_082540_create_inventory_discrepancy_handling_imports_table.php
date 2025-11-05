<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryDiscrepancyHandlingImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_discrepancy_handling_imports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->bigInteger('exc_shortage_warehouse_import_id')->nullable();
            $table->bigInteger('warehouse_import_id')->nullable();
            $table->string('warehouse_import_code')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->bigInteger('warehouse_import_request_id')->nullable();
            $table->bigInteger('product_import_request_id')->nullable();
            $table->string('product_import_request_code')->nullable();
            $table->bigInteger('inland_buy_contract_new_id')->nullable();
            $table->string('inland_buy_contract_new_code')->nullable();
            $table->text('note')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->string('attachments')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approve_comment')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->bigInteger('invoice2_id')->nullable();
            $table->string('invoice2_code')->nullable();
            $table->text('template_supplier');
            $table->bigInteger('template_supplier_id')->nullable();
            $table->text('template_insurance');
            $table->bigInteger('template_insurance_id')->nullable();
            $table->bigInteger('insurance_company')->nullable();
            $table->string('insurance')->nullable();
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
        Schema::dropIfExists('inventory_discrepancy_handling_imports');
    }
}
