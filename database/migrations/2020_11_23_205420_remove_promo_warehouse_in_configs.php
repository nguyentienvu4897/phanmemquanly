<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemovePromoWarehouseInConfigs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->dropForeign(['promo_warehouse_id']);
            $table->dropColumn('promo_warehouse_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configs', function (Blueprint $table) {
            $table->unsignedBigInteger('promo_warehouse_id')->nullable();
            $table->foreign('promo_warehouse_id')->references('id')->on('warehouses');
        });
    }
}
