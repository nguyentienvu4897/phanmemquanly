<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBillCommissionSettlementQuartersV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarters', function (Blueprint $table) {
            $table->dropColumn('attachment');
            $table->text('attachments')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bill_commission_settlement_quarters', function (Blueprint $table) {
            $table->dropColumn('attachments');
            $table->text('attachment');
        });
    }
}
