<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrAccountingServicesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_accounting_services', function (Blueprint $table) {
            $table->bigInteger('wr_approve_result_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_accounting_services', function (Blueprint $table) {
            $table->dropColumn('wr_approve_result_id');
        });
    }
}
