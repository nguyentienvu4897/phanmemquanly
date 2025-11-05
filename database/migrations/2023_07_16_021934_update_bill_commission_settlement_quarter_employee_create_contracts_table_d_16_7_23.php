<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBillCommissionSettlementQuarterEmployeeCreateContractsTableD16723 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bill_commission_settlement_quarter_employee_create_contracts', function (Blueprint $table) {
            $table->decimal('sum_commission_cost', 16, 2)->comment('thưởng thực hiện hợp đồng');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
