<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentAuthorizationDetailProductExportRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_authorization_detail_product_export_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('bill_payment_authorization_detail_id');
            $table->integer('product_export_request_id');
            $table->float('allocated_value', 16, 2)->default(0);
            $table->float('allocated_value_exchange', 16, 2)->default(0);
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
        Schema::dropIfExists('bill_payment_authorization_detail_product_export_requests');
    }
}
