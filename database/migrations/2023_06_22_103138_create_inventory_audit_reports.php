<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryAuditReports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_audit_reports', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->date('date_from');
            $table->date('date_to');
            $table->unsignedBigInteger('warehouse_id');
            $table->foreign('warehouse_id')->on('warehouses')->references('id');
            $table->text('inventory')->nullable();
            $table->string('note')->nullable();
            $table->text('attachments')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->float('surplus_qty', 16, 2)->default(0);
            $table->float('deficient_qty', 16, 2)->default(0);
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('inventory_audit_report_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('self_inventory_id');
            $table->bigInteger('product_id');
            $table->string('product_code');
            $table->string('product_name');
            $table->string('model_name');
            $table->bigInteger('model_id');
            $table->text('acc_warehouses');
            $table->float('raw_qty', 12, 2)->default(0);
            $table->float('qty', 12, 2)->default(0);
            $table->float('sell_price', 16, 2)->default(0);
            $table->float('cost_price', 16, 2)->default(0);
            $table->bigInteger('handleable_id')->nullable();
            $table->string('handleable_type')->nullable();
            $table->string('handleable_code')->nullable();
            $table->string('reason');
            $table->tinyInteger('type_handle_price')->default(1);
            $table->float('employee_cost_percent')->default(0);
            $table->float('company_cost_percent')->default(0);
            $table->bigInteger('fee_bearer_id')->comment('người chịu phí');
            $table->string('fee_bearer_name')->comment('người chịu phí');
            $table->float('employee_cost')->default(0);
            $table->float('company_cost')->default(0);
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
        Schema::dropIfExists('inventory_audit_reports');
        Schema::dropIfExists('inventory_audit_report_details');
    }
}
