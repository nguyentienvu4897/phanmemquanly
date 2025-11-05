<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToWarehousePrepickRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_prepick_requests', function (Blueprint $table) {
            $table->string('delivery_place')->nullable();
            $table->string('customer_contact_phone')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_prepick_requests', function (Blueprint $table) {
            $table->dropColumn('delivery_place');
            $table->dropColumn('customer_contact_phone');
        });
    }
}
