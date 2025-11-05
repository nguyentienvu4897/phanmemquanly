<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFooterColumnToWrServiceContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->text('footer')->nullable();
            $table->bigInteger('wr_service_quotation_id')->nullable()->change();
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
            $table->dropColumn('footer');
            $table->bigInteger('wr_service_quotation_id')->nullable(false)->change();
        });
    }
}
