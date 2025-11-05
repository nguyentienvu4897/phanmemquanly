<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordFastDeliveryCustomerProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_fast_delivery_customer_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('import_record_fast_delivery_customer_id');
            $table->integer('import_record_fast_delivery_id');
            $table->integer('import_record_id');
            $table->integer('product_id');
            $table->string('product_name');
            $table->string('product_code');
            $table->tinyInteger('method');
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
        Schema::dropIfExists('import_record_fast_delivery_customer_products');
    }
}
