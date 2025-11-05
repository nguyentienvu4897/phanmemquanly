<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionAccountingRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition_accounting_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->bigInteger('firm_warranty_confirm_id')->nullable();
            $table->string('firm_warranty_confirm_code')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->tinyInteger('type')->nullable();
            $table->tinyInteger('object_type')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('customer_id')->nullable();
            $table->string('customer_code')->nullable();
            $table->string('customer_name')->nullable();
            $table->float('money', 16, 2)->default(0);
            $table->text('note')->nullable();
            $table->text('attachments')->nullable();
            $table->dateTime('send_date')->nullable();
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approver_time')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->bigInteger('part_id');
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
        Schema::dropIfExists('addition_accounting_requests');
    }
}
