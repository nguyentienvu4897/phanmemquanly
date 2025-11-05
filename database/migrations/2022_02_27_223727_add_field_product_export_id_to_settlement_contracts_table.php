<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProductExportIdToSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('product_export_request_id')->nullable()->after('contractable_type');
            $table->string('product_export_request_code')->nullable()->after('product_export_request_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->dropColumn('product_export_request_id');
            $table->dropColumn('product_export_request_code');
        });
    }
}
