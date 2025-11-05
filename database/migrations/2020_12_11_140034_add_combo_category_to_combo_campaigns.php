<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddComboCategoryToComboCampaigns extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('combo_campaigns', function (Blueprint $table) {
            $table->unsignedBigInteger('combo_category_id')->nullable();
            $table->foreign('combo_category_id')->references('id')->on('combo_categories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('combo_campaigns', function (Blueprint $table) {
            $table->dropForeign(['combo_category_id']);
            $table->dropColumn('combo_category_id');
        });
    }
}
