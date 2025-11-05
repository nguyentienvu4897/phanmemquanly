<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsBonusToSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('firm_settlement_contract_detail', function (Blueprint $table) {
            $table->decimal('redundancy_cost', 15)->after('adjust_price_after_vat')->default(0)->comment('Chi phí dự phòng');
            $table->decimal('bonus_contract_before_vat', 15)->after('redundancy_cost')->default(0)->comment('Thưởng hợp đồng trước thuế');
            $table->decimal('bonus_contract', 15)->after('bonus_contract_before_vat')->default(0)->comment('Thưởng hợp đồng');
            $table->decimal('additional_cost_contract', 15)->after('bonus_contract')->default(0)->comment('Chi phí phát sinh thực hiện hợp đồng');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('firm_settlement_contract_detail', function (Blueprint $table) {
            $table->dropColumn('redundancy_cost');
            $table->dropColumn('bonus_contract_before_vat');
            $table->dropColumn('bonus_contract');
            $table->dropColumn('additional_cost_contract');
        });
    }
}
