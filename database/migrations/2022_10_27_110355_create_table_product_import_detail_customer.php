<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableProductImportDetailCustomer extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_import_detail_customers', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('product_import_id');
            $table->bigInteger('customer_id');
            $table->string('customer_name');
            $table->bigInteger('contract_detail2_id');
            $table->bigInteger('order_request2_id');
            $table->bigInteger('order_import_detail_id');
            $table->float('order_qty')->default(0);
            $table->float('qty')->default(0);
            $table->tinyInteger('allocation')->default(0);
            $table->dateTime('expire_prepick_date')->nullable();
            $table->bigInteger('product_id');
            $table->float('unit_coefficient')->default(1);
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
        Schema::dropIfExists('product_import_detail_customers');
    }
}
