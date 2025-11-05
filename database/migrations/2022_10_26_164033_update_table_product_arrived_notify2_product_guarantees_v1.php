<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductArrivedNotify2ProductGuaranteesV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_arrived_notify2_product_guarantees', function (Blueprint $table) {
            $table->text('annex_addition_json')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_arrived_notify2_product_guarantees', function (Blueprint $table) {
            $table->dropColumn('annex_addition_json');
        });
    }
}
