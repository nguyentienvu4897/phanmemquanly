<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractExtendProductServiceItemV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->integer('available_qty')->default(0);
        });
        DB::statement('UPDATE wr_service_contract_extend_product_service_items SET available_qty = qty');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contract_extend_product_service_items', function (Blueprint $table) {
            $table->dropColumn('available_qty');
        });
    }
}
