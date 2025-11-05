<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceCostsV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_cost2', function (Blueprint $table) {
            $table->dropColumn('root_value');
            $table->dropColumn('discount_value');
            $table->dropColumn('release_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('invoice_cost2', function (Blueprint $table) {
            $table->float('root_value');
            $table->float('discount_value');
            $table->dateTime('release_date');
        });
    }
}
