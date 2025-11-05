<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldFirmTabIdToTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_tab_id')->after('firm_contract_id')->nullable();
        });
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_tab_id')->after('contractable_type')->nullable();
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->unsignedBigInteger('firm_tab_id')->after('contractable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('firm_tab_id');
        });
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->dropColumn('firm_tab_id');
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->dropColumn('firm_tab_id');
        });
    }
}
