<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldTotalExtraExpenseTableProjectQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->decimal('total_other_cost_value_extra', 16, 2)->comment('Doanh số vượt trội trên chi phí');
            $table->decimal('total_other_cost_before_discount', 16, 2)->comment('Thành tiền chi phí');
            $table->decimal('total_other_cost_after_discount', 16, 2)->comment('thành tiền chi phi sau giảm');
            $table->decimal('total_other_cost_before_vat', 16, 2)->comment('thành tiền chi phi trước vat');;
            $table->decimal('total_other_cost_vat', 16, 2)->comment('VAT chi phí');;
            $table->decimal('total_other_cost_after_vat', 16, 2)->comment(' Thành tiền chi phí sau VAT');

            $table->decimal('delivery_cost_discount_percent', 5, 2)->default(0)->comment('Giảm giá chi phí vận chuyển %');
            $table->decimal('delivery_cost_discount', 16, 2)->default(0)->comment('Giảm giá chi phí vận chuyển');
            $table->decimal('delivery_cost_after_discount', 16, 2)->comment('Chi phí vận chuyển sau giảm');
            $table->decimal('delivery_cost_extra', 16, 2)->comment('Doanh số vượt trội vận chuyển');
            $table->decimal('delivery_cost_after_extra', 16, 2)->comment('Chi phí vận chuyển sau gửi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('total_extra_expense');
            $table->dropColumn('total_other_cost_before_discount');
            $table->dropColumn('total_other_cost_after_discount');
            $table->dropColumn('total_other_cost_before_vat');
            $table->dropColumn('total_other_cost_vat');
            $table->dropColumn('total_other_cost_after_vat');
            $table->dropColumn('delivery_cost_discount_percent');
            $table->dropColumn('delivery_cost_after_discount');
            $table->dropColumn('delivery_cost_discount');
            $table->dropColumn('delivery_cost_extra');
            $table->dropColumn('delivery_cost_after_extra');
        });
    }
}
