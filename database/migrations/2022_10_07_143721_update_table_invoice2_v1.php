<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoice2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice2', function (Blueprint $table) {
            $table->integer('delivery_condition_id')->nullable();
            $table->bigInteger('start_port_id')->nullable();
            $table->bigInteger('end_port_id')->nullable();
            $table->float('sum_cost', 16, 2)->default(0);
            $table->float('sale_invoice', 16, 2)->default(0);
            $table->float('amount_invoice', 16, 2)->default(0);
            $table->float('payed_contract', 16, 2)->default(0);
            $table->float('payed_invoice', 16, 2)->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice2', function (Blueprint $table) {
            $table->dropColumn('delivery_condition_id');
            $table->dropColumn('start_port_id');
            $table->dropColumn('end_port_id');
            $table->dropColumn('sum_cost');
            $table->dropColumn('sale_invoice');
            $table->dropColumn('amount_invoice');
            $table->dropColumn('payed_contract');
            $table->dropColumn('payed_invoice');
        });
    }
}
