<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImportRecordProductDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('import_record_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('parent_id');
            $table->integer('import_record_id');
            $table->integer('order_request_detail2_id')->nullable();
            $table->integer('purchase_invoice_customer_id');
            $table->integer('type');
            $table->integer('summary_detail_id')->nullable();
            $table->integer('order_request2_id')->nullable();
            $table->integer('order_summary2_id')->nullable();
            $table->integer('summary_product_id')->nullable();
            $table->integer('product_id');
            $table->integer('unit_id');
            $table->decimal('qty',10,2);
            $table->string('customer_name')->nullable();
            $table->integer('customer_id')->nullable();
            $table->double('arrived_qty')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->double('invoice_qty')->nullable();
            $table->double('annex_qty')->nullable();
            $table->double('available_qty')->nullable();
            $table->dateTime('delivery_expected_time')->nullable();
            $table->dateTime('delivery_expected_time_pi')->nullable();
            $table->dateTime('expected_time')->nullable();
            $table->dateTime('expected_port')->nullable();
            $table->double('price',16,4)->nullable();
            $table->double('price_pi',16,4)->nullable();
            $table->string('method');
            $table->dateTime('date_needed')->nullable();
            $table->text('request_note')->nullable();
            $table->integer('group_end_port_id')->nullable();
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
        Schema::dropIfExists('import_record_product_details');
    }
}
