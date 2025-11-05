<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRuleInlandProductArrivedNotifyProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('rule_inland_product_arrived_notify_product_details', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id', 'ripanpd_ripanp')->references('id')->on('rule_inland_product_arrived_notify_products');

            $table->unsignedBigInteger('rule_inland_product_arrived_notify_id');
            $table->foreign('rule_inland_product_arrived_notify_id', 'ripanpd_ripan')->references('id')->on('rule_inland_product_arrived_notifies');

            $table->integer('type');

            $table->unsignedBigInteger('summary_detail_id')->nullable();
            $table->foreign('summary_detail_id', 'ripanpd_iospcd')->references('id')->on('inland_order_summary_product_customer_detail2');

            $table->unsignedBigInteger('inland_order_request2_id')->nullable();
            $table->foreign('inland_order_request2_id', 'ripanpd_ior')->references('id')->on('inland_order_request2');

            $table->unsignedBigInteger('summary_product_id')->nullable();
            $table->foreign('summary_product_id', 'ripanpd_iosp')->references('id')->on('inland_order_summary_product2');

            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id', 'ripanpd_p')->references('id')->on('products');

            $table->unsignedBigInteger('unit_id');
            $table->foreign('unit_id', 'ripanpd_u')->references('id')->on('units');

            $table->decimal('qty', 10, 2);
            $table->decimal('unit_coefficient', 10, 2);
            $table->decimal('supplier_price', 16, 2);

            $table->unsignedBigInteger('customer_id')->nullable();
            $table->foreign('customer_id', 'ripanpd_c')->references('id')->on('customers');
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
        Schema::dropIfExists('rule_inland_product_arrived_notify_product_details');
    }
}
