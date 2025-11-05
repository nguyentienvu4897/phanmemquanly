<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLiquidationToQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotations', function (Blueprint $table) {
			$table->decimal('total_cost_before_liquidation', 16, 2)->nullable()->comment('Thành tiền trước thanh lý');
            $table->decimal('total_liquidation_sale', 16, 2)->default(0)->comment('Tổng giảm giá thanh lý');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quotations', function (Blueprint $table) {
			$table->dropColumn('total_cost_before_liquidation');
            $table->dropColumn('total_liquidation_sale');
        });
    }
}
