<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerDemandIdsToFirmQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_quotations', function (Blueprint $table) {
            $table->text('customer_demand_ids')->nullable();
            $table->dropColumn('customer_demand_id');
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
            $table->dropColumn('customer_demand_ids');
        });
    }
}
