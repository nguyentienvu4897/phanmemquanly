<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableFastDeliveryCustomerV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->float('amount', 16, 2)->default(0);
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
        Schema::table('fast_delivery_customers', function (Blueprint $table) {
            $table->float('amount');
        });

    }
}
