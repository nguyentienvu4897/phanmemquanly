<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerDemandIdToFirmQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->integer('customer_demand_id')->nullable();
            $table->text('note')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->dropColumn('customer_demand_id');
            $table->dropColumn('note');
        });
    }
}
