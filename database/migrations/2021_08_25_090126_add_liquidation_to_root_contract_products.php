<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLiquidationToRootContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->decimal('price_before_liquidation', 16, 2)->nullable()->comment('Giá trước thanh lý');
			$table->decimal('total_amount_before_liquidation', 16, 2)->nullable()->comment('Tổng thành tiền trước thanh lý');
			$table->decimal('rate_liquidation', 5, 2)->default(0)->comment('% giảm giá thanh lý');
			$table->decimal('liquidation_sale', 16, 2)->default(0)->comment('Giảm giá thanh lý trên đơn giá');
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
        Schema::table('root_contract_products', function (Blueprint $table) {
			$table->dropColumn('price_before_liquidation');
			$table->dropColumn('total_amount_before_liquidation');
			$table->dropColumn('rate_liquidation');
			$table->dropColumn('liquidation_sale');
			$table->dropColumn('total_liquidation_sale');
        });
    }
}
