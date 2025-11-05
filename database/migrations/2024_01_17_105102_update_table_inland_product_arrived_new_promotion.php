<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandProductArrivedNewPromotion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_product_arrived_new_promotions', function (Blueprint $table) {
            $table->float('arrived_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_product_arrived_new_promotions', function (Blueprint $table) {
            $table->dropColumn('arrived_qty');
        });
    }
}
