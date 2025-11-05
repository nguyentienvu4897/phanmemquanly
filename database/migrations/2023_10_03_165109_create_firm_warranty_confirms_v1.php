<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmWarrantyConfirmsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_warranty_confirms', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('firm_warranty_request_id');
            $table->bigInteger('firm_warranty_id');
            $table->string('firm_warranty_code')->nullable();
            $table->bigInteger('supplier_id');
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('code')->unique();
            $table->tinyInteger('status');
            $table->bigInteger('brand_id');
            $table->string('brand_name');
            $table->bigInteger('manufacture_id');
            $table->string('manufacture_name');
            $table->bigInteger('approver_request_id');
            $table->bigInteger('approver_id');
            $table->dateTime('approved_time')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->bigInteger('part_id');
            $table->string('note')->nullable();
            $table->timestamps();
        });

        Schema::create('firm_warranty_confirm_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_warranty_confirm_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('english_name')->nullable();
            $table->string('product_code');
            $table->bigInteger('model_id');
            $table->string('model_name');
            $table->string('all_barcodes')->nullable();
            $table->bigInteger('unit_id');
            $table->string('unit_name');
            $table->string('note')->nullable();
            $table->string('serial')->nullable();
            $table->text('content');
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->string('customer_code')->nullable();
            $table->bigInteger('contractable_id')->nullable();
            $table->string('contractable_type')->nullable();
            $table->string('contractable_code')->nullable();
            $table->dateTime('handover_date')->nullable();
            $table->bigInteger('currency_id');
            $table->float('exchange_rate');
            $table->text('attachment')->nullable();
            $table->tinyInteger('in_stock')->default(0);
            $table->timestamps();
        });

        Schema::create('firm_warranty_confirm_product_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_warranty_confirm_id');
            $table->bigInteger('firm_warranty_confirm_product_id');
            $table->bigInteger('product_id');
            $table->string('product_code');
            $table->string('product_name');
            $table->string('english_name')->nullable();
            $table->float('qty')->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->tinyInteger('status')->default(0);
            $table->timestamps();
        });

        Schema::create('firm_warranty_confirm_product_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_warranty_confirm_id');
            $table->bigInteger('firm_warranty_confirm_product_id');
            $table->string('cost_name');
            $table->string('english_name')->nullable();
            $table->float('amount', 16, 2)->default(0);
            $table->float('amount_confirm', 16, 2)->default(0);
            $table->float('amount_foreign', 16, 2)->default(0);
            $table->float('amount_foreign_confirm', 16, 2)->default(0);
            $table->string('note')->nullable();
            $table->tinyInteger('status')->default(0);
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
        Schema::dropIfExists('firm_warranties');
        Schema::dropIfExists('firm_warranty_products');
        Schema::dropIfExists('firm_warranty_product_costs');
        Schema::dropIfExists('firm_warranty_product_items');
    }
}
