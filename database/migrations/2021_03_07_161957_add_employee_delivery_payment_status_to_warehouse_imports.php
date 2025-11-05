<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEmployeeDeliveryPaymentStatusToWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->integer('employee_delivery_payment_status')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropColumn('employee_delivery_payment_status');
        });
    }
}
