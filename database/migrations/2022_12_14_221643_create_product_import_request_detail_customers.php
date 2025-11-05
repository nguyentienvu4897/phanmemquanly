<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImportRequestDetailCustomers extends Migration
{
    /**
     * Run the migrations.
     *  'product_import_request_detail_id',
        'inland_buy_contract_new_detail_id',
        'inland_order_request_new_id',
        'inland_product_arrived_new_detail_id',
        'product_id',
        'unit_id',
        'customer_id',
        'customer_name',
        'type',
        'qty',
        'price',
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_request_detail_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('product_import_request_detail_id');
            $table->bigInteger('inland_buy_contract_new_detail_id');
            $table->bigInteger('inland_order_request_new_id');
            $table->bigInteger('inland_product_arrived_new_detail_id');
            $table->bigInteger('product_id');
            $table->bigInteger('unit_id');
            $table->bigInteger('customer_id')->nullable();
            $table->string('customer_name')->nullable();
            $table->tinyInteger('type');
            $table->float('qty')->default(0);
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
        Schema::dropIfExists('product_import_request_detail_customers');
    }
}
