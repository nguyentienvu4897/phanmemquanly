<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToDeliveryPaymentRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_payment_requests', function (Blueprint $table) {
            $table->integer('supplier_type')->nullable();
            $table->integer('driver_type')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drives');
            $table->unsignedBigInteger('company_driver_id')->nullable();
            $table->foreign('company_driver_id')->references('id')->on('employee_infos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_payment_requests', function (Blueprint $table) {
            $table->dropColumn('supplier_type');
            $table->dropColumn('driver_type');
            $table->dropForeign(['driver_id']);
            $table->dropColumn('driver_id');
            $table->dropForeign(['company_driver_id']);
            $table->dropColumn('company_driver_id');
        });
    }
}
