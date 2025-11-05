<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillCommissionSettlementQuarters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_commission_settlement_quarters', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->float('sum_actual_sale', 12,2)->default(0);
            $table->float('sum_diff_employee_amount', 12,2)->default(0);
            $table->float('sum_commission_month_contract', 12,2)->default(0);
            $table->float('sum_commission_month_employee', 12,2)->default(0);
            $table->float('sum_commission_quarter_contract', 12,2)->default(0);
            $table->float('sum_commission_quarter_employee', 12,2)->default(0);
            $table->float('sum_commission_contract', 12,2)->default(0);
            $table->float('sum_commission_employee',12, 2)->default(0);
            $table->float('sum_commission_bonus_employee', 12,2)->default(0);
            $table->float('sum_commission_bonus_contract',12, 2)->default(0);
            $table->timestamp('date_from');
            $table->timestamp('date_to');
            $table->timestamp('date_accounting');
            $table->integer('type_object');
            $table->bigInteger('department_id');
            $table->bigInteger('part_id')->nullable();
            $table->string('note')->nullable();
            $table->string('attachment')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: đang tạo, 2: đợi duyệt, 3: đã hạch toán');
            $table->bigInteger('created_company_id')->nullable();
            $table->bigInteger('created_department_id')->nullable();
            $table->bigInteger('created_part_id')->nullable();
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
        Schema::dropIfExists('bill_commission_settlement_quarters');
    }
}
