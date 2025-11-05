<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWrServiceContractV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->text('summary_cost')->nullable();
            $table->text('warranty')->nullable();
            $table->text('repair_maintain')->nullable();
            $table->text('sum_merchandise')->nullable();
            $table->text('total')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('summary_cost');
            $table->dropColumn('warranty');
            $table->dropColumn('repair_maintain');
            $table->dropColumn('sum_merchandise');
            $table->dropColumn('total');
        });
    }
}
