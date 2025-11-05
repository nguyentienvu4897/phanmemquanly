<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExcShortageWarehouseImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('exc_shortage_warehouse_imports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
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
            $table->tinyInteger('step')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->string('attachments')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('exc_shortage_warehouse_imports');
    }
}
