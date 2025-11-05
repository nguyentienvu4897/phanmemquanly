<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInvoiceCostsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('invoice_cost2', function (Blueprint $table) {
            $table->dropColumn('addition_annex_json');
        });
        Schema::table('invoice_cost2', function (Blueprint $table) {
            $table->text('annex_addition_json')->nullable();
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
            $table->text('addition_annex_json')->nullable();
        });
        Schema::table('invoice_cost2', function (Blueprint $table) {
            $table->dropColumn('annex_addition_json');
        });
    }
}
