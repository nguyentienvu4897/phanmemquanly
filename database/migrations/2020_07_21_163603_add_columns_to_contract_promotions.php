<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToContractPromotions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->unsignedBigInteger('model_id')->nullable();
            $table->foreign('model_id')->references('id')->on('product_models');
            $table->string('unit_name')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->string('origin_name')->nullable();
            $table->renameColumn('model', 'model_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_promotions', function (Blueprint $table) {
            $table->dropForeign(['model_id']);
            $table->dropColumn('model_id');
            $table->dropColumn('unit_name');
            $table->dropColumn('brand_name');
            $table->dropColumn('manufacture_name');
            $table->dropColumn('origin_name');
            $table->renameColumn('model_name', 'model');
        });
    }
}
