<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAllocatedPriceToRootContractProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_contract_products', function (Blueprint $table) {
            $table->decimal('allocated_price', 16, 2)->nullable()->comment('Đơn giá sau khi phân bổ giảm');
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
            $table->dropColumn('allocated_price');
        });
    }
}
