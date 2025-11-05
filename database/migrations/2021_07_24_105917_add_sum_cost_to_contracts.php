<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSumCostToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('sum_cost_before_discount', 16, 2)->default(0)->comment('Tổng chi phí trước giảm giá');
			$table->decimal('sum_cost_after_discount', 16, 2)->default(0)->comment('Tổng chi phí sau giảm giá');
			$table->decimal('sum_cost', 16, 2)->default(0)->comment('Tổng chi phí sau Doanh số vượt trội');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('sum_cost_before_discount');
			$table->dropColumn('sum_cost_after_discount');
			$table->dropColumn('sum_cost');
        });
    }
}
