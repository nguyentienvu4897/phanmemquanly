<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToContractComboGroupOptionProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contract_combo_group_option_products', function (Blueprint $table) {
            $table->unsignedBigInteger('combo_option_product_id');
            $table->foreign('combo_option_product_id', 'cccgop_ccgop')->references('id')->on('combo_campaign_checkpoint_group_option_products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contract_combo_group_option_products', function (Blueprint $table) {
            $table->dropForeign('cccgop_ccgop');
            $table->dropColumn('combo_option_product_id');
        });
    }
}
