<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToProjectQuotaionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('delivery_cost_after_extra');
            $table->renameColumn('total_other_cost_before_discount', 'total_other_cost');
            $table->renameColumn('total_without_vat', 'total_before_vat');
            $table->dropColumn('count');
            $table->dropColumn('sum_cost');

            $table->decimal('total_cost', 16)->nullable()->after('footer')->comment('Tổng tiền hàng')->change();
            $table->decimal('total_extra_cost', 16)->nullable()->after('total_cost')->comment('Doanh số vượt trội hàng')->change();
            $table->decimal('sale_invoice', 16)->nullable()->after('total_extra_cost')->comment('Giảm giá hàng')->change();
            $table->decimal('cost_after_sale', 16)->nullable()->after('sale_invoice')->comment('Tiền hàng sau giảm giá')->change();
            $table->decimal('cost_before_vat', 16)->nullable()->after('cost_after_sale')->comment('Tiền hàng trước thuế')->change();
            $table->decimal('vat_cost', 16)->nullable()->after('cost_before_vat')->comment('Thuế VAT')->change();
            $table->decimal('cost_after_vat', 16)->nullable()->after('vat_cost')->comment('Tiền hàng sau thuế')->change();


            $table->decimal('total_other_cost_value_extra', 16)->nullable()->after('total_other_cost')->comment('Doanh số vượt trội dịch vụ')->change();
            $table->decimal('total_other_cost_value_discount', 16)->nullable()->after('total_other_cost_value_extra')->comment('Giảm giá dịch vụ');
            $table->decimal('total_other_cost_after_discount', 16)->nullable()->after('total_other_cost_value_discount')->comment('Tiền dịch vụ sau giảm giá')->change();
            $table->decimal('total_other_cost_before_vat', 16)->nullable()->after('total_other_cost_after_discount')->comment('Tiền dịch vụ trước thuế')->change();
            $table->decimal('total_other_cost_vat', 16)->nullable()->after('total_other_cost_before_vat')->comment('Thuế VAT')->change();
            $table->decimal('total_other_cost_after_vat', 16)->nullable()->after('total_other_cost_vat')->comment('Tiền dịch vụ sau thuế')->change();

            $table->decimal('delivery_cost', 16)->nullable()->after('total_other_cost_after_vat')->comment('Chi phí vận chuyển')->change();
            $table->decimal('delivery_cost_extra', 16)->nullable()->after('delivery_cost')->comment('Doanh số vượt trội vận chuyển')->change();
            $table->decimal('delivery_cost_discount_percent', 16)->nullable()->after('delivery_cost_extra')->comment('% Giảm giá vận chuyển')->change();
            $table->decimal('delivery_cost_discount', 16)->nullable()->after('delivery_cost_discount_percent')->comment('Giảm giá vận chuyển')->change();
            $table->decimal('delivery_cost_after_discount', 16)->nullable()->after('delivery_cost_discount')->comment('Tiền vận chuyển sau giảm giá')->change();
            $table->decimal('delivery_vat_percent', 16)->nullable()->after('delivery_cost_after_discount')->comment('Thuế VAT %')->change();
            $table->decimal('delivery_vat_cost', 16)->nullable()->after('delivery_vat_percent')->comment('Thuế VAT')->change();

            $table->decimal('delivery_cost_after_vat', 16)->nullable()->after('delivery_vat_cost')->comment('Tiền vận chuyển sau thuế');

            $table->decimal('total_cost_all', 16)->nullable()->after('delivery_cost_after_vat')->comment('Tổng thành tiền');
            $table->decimal('total_extra_price', 16)->nullable()->after('total_cost_all')->comment('Tổng điều chỉnh giá');
            $table->decimal('total_discount_price', 16)->nullable()->after('total_extra_price')->comment('Tổng giảm giá')->change();
            $table->decimal('total_cost_all_after_discount', 16)->nullable()->after('total_discount_price')->comment('Tổng tiền sau giảm giá');
            $table->decimal('vat_extra_cost_percent', 16)->nullable()->after('total_cost_all_after_discount')->comment('% Thuế TNCN tạm tính')->change();
            $table->decimal('vat_extra_cost', 16)->nullable()->after('vat_extra_cost_percent')->comment('Thuế TNCN tạm tính')->change();
            $table->decimal('commission_cost_percent', 16)->nullable()->after('vat_extra_cost')->comment('% Hoa hồng')->change();
            $table->decimal('cost_for_commission', 16)->nullable()->after('commission_cost_percent');
            $table->decimal('commission_cost', 16)->nullable()->after('cost_for_commission')->comment('Hoa hồng')->change();
            $table->decimal('total_vat_cost', 16)->nullable()->after('total_before_vat')->comment('Tổng thuế VAT')->change();
            $table->decimal('payed_cost', 16)->nullable()->after('total_vat_cost')->comment('Thành tiền sau thuế')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotaions', function (Blueprint $table) {
            //
        });
    }
}
