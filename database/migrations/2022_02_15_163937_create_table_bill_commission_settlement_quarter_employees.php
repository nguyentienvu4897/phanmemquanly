<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillCommissionSettlementQuarterEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_commission_settlement_quarter_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('bill_commission_settlement_quarter_id');
            $table->bigInteger('employee_id');
            $table->float('sum_actual_sale', 12,2)->default(0)->comment('ds thực thu');
            $table->float('sum_diff_employee_amount',12,2)->default(0)->comment('chênh lệch nvkd');
            $table->float('sum_commission_month_contract',12,2)->default(0)->comment('hoa hồng tháng theo hd');
            $table->float('sum_commission_month_employee',12,2)->default(0)->comment('hoa hồng tháng theo nv');
            $table->float('sum_commission_quarter_contract',12,2)->default(0)->comment('hoa hồng quý theo hd');
            $table->float('sum_commission_quarter_employee',12,2)->default(0)->comment('hoa hồng quý theo nv');
            $table->float('sum_commission_contract',12,2)->default(0)->comment('tổng Thưởng năng suất theo hd');
            $table->float('sum_commission_employee',12,2)->default(0)->comment('tổng Thưởng năng suất theo nhân viên');
            $table->integer('progressive_rule_percent')->default(0)->comment('lũy tiến theo quy chế');
            $table->integer('progressive_offer_percent')->default(0)->comment('lũy tiến theo đề xuất');
            $table->integer('progressive_approval_percent')->default(0)->comment('lũy tiến theo duyệt');
            $table->float('sum_commission_bonus_contract', 12, 2)->default(0)->comment('hoa hồng thưởng thêm theo hd');
            $table->float('sum_commission_bonus_employee', 12, 2)->default(0)->comment('hoa hồng thưởng thêm theo nhân viên');
            $table->float('sum_income_quarter', 12, 2)->default(0)->comment('tổng thu nhập từ bán hàng theo quý');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bill_commission_settlement_quarter_employees');
    }
}
