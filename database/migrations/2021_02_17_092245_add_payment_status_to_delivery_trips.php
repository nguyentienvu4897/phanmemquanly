<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPaymentStatusToDeliveryTrips extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->integer('payment_status')->default(1);
            $table->decimal('company_pay', 16, 2)->default(0);
            $table->decimal('cost_need_allocation', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('delivery_trips', function (Blueprint $table) {
            $table->dropColumn('payment_status');
            $table->dropColumn('company_pay');
            $table->dropColumn('cost_need_allocation');
        });
    }
}
