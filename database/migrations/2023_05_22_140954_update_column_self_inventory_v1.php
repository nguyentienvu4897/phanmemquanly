<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateColumnSelfInventoryV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('self_inventory_products', function (Blueprint $table) {
            $table->float('qty', 12, 2)->default(0);
            $table->string('company_rental_qtys')->nullable();
        });
        Schema::table('self_inventory_product_position_details', function (Blueprint $table) {
            $table->bigInteger('company_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('self_inventory_products', function (Blueprint $table) {
            $table->drop('qty');
            $table->drop('company_rental_qtys');
        });
        Schema::table('self_inventory_product_position_details', function (Blueprint $table) {
            $table->dropColumn('company_id');
        });
    }
}
