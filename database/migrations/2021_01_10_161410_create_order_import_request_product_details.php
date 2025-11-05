<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderImportRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_import_request_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'oirpd_oirp')->references('id')->on('order_import_request_products');

            $table->unsignedBigInteger('order_import_request_id');
            $table->foreign('order_import_request_id', 'oirpd_oir')->references('id')->on('order_import_requests');

            $table->unsignedBigInteger('notify_detail_id')->nullable();
            $table->foreign('notify_detail_id', 'oirpd_panpd')->references('id')->on('product_arrived_notify_product_detail2');

            $table->unsignedBigInteger('contract_detail_id')->nullable();
            $table->foreign('contract_detail_id', 'oirpd_bcpd')->references('id')->on('buy_contract_product_detail2');

            $table->unsignedBigInteger('buy_contract2_id')->nullable();
            $table->foreign('buy_contract2_id', 'oirpd_bc')->references('id')->on('buy_contract2');

            $table->unsignedBigInteger('warehouse_id');
            $table->foreign('warehouse_id')->references('id')->on('warehouses');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id')->references('id')->on('units');

            $table->decimal('unit_coefficient', 10, 2);
            $table->decimal('qty', 10, 2);

            $table->decimal('supplier_price', 16, 2);
            $table->decimal('import_tax_percent', 6, 2);
            $table->decimal('import_tax', 16, 2);

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name')->nullable();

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
        Schema::dropIfExists('order_import_request_product_details');
    }
}
