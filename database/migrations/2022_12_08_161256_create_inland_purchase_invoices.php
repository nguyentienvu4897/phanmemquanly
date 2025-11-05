<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandPurchaseInvoices extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_purchase_invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('inland_order_summary_new_id');
            $table->string('inland_order_summary_new_code');
            $table->string('pi_number');
            $table->dateTime('pi_date');
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('supplier_id');
            $table->string('supplier_name');
            $table->string('supplier_code');
            $table->bigInteger('brand_id')->nullable();
            $table->string('brand_name')->nullable();
            $table->bigInteger('manufacture_id')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->bigInteger('buyer_id');

            $table->bigInteger('rule_contract_id')->nullable();
            $table->string('rule_contract_code')->nullable();
            
            $table->string('note')->nullable();
            $table->string('attachments')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->tinyInteger('status');
            $table->bigInteger('approver_id');
            $table->dateTime('approved_time');

            $table->float('total_pay', 16, 2)->default(0);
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
        Schema::dropIfExists('inland_purchase_invoices');
    }
}
