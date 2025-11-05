<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectInfoPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_contract_info_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('project_contract_id');
            $table->foreign('project_contract_id')->references('id')->on('project_contracts');
            $table->decimal('total_cost', 16,2)->default(0);
            $table->decimal('sale_invoice', 16,2)->comment('giảm giá đơn hàng')->default(0);
            $table->decimal('discount', 16,2)->comment('khuyến mãi')->default(0);
            $table->decimal('total_extra_cost', 16,2)->comment('tổng tiền Doanh số vượt trội')->default(0);
            $table->decimal('delivery_cost', 16,2)->comment('chi phí vận chuyển')->default(0);
            $table->decimal('vat_extra_cost_percent', 5,2)->comment('% Thuế Doanh số vượt trội')->default(0);
            $table->decimal('vat_extra_cost', 16,2)->comment('Thuế Doanh số vượt trội')->default(0);
            $table->decimal('commission_cost_percent', 5,2)->comment('% hoa hồng')->default(0);
            $table->decimal('commission_cost', 16,2)->comment('Hoa hồng')->default(0);
            
            $table->decimal('delivery_cost_discount_percent', 5,2)->comment('% giảm giá vận chuyển')->default(0);
            $table->decimal('delivery_cost_discount', 16,2)->comment('giảm giá vận chuyển')->default(0);
            $table->decimal('delivery_cost_extra', 16,2)->comment('Doanh số vượt trội vận chuyển')->default(0);
            $table->decimal('delivery_cost_before_discount', 16,2)->comment('Chi phí vận chuyển trước khi  giảm giá')->default(0);
            $table->decimal('sum_cost_before_discount', 16,2)->comment('Thành tiền chi phí khác')->default(0);
            $table->decimal('sum_cost_after_discount', 16,2)->comment('Thành tiền chi phí sau giảm')->default(0);
            $table->decimal('sum_cost', 16,2)->comment('Thành tiền chi phí sau gửi')->default(0);
            $table->decimal('cost_after_commission', 16,2)->comment('Thành tiền hàng hóa sau gửi')->default(0);
            $table->decimal('cost_after_sale', 16,2)->comment('Thành tiền hàng hóa sau giảm')->default(0);
            $table->decimal('vat_percent', 5,2)->comment('% vat')->default(0);
            $table->decimal('vat_cost', 16,2)->comment('giá trị vat')->default(0);
            $table->decimal('cost_before_vat', 16,2)->comment('tổng hợp giá trị hợp đồng trước thuế')->default(0);
            $table->decimal('payed_cost', 16,2)->comment('Tổng giá trị hợp đồng sau thuế')->default(0);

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
        Schema::dropIfExists('project_contract_info_payments');
    }
}
