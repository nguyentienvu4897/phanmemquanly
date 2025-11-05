<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterProductExportRequestComboGroupOptions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_combo_group_options', function (Blueprint $table) {
            $table->foreign('parent_id', 'percg_percgo')->references('id')->on('product_export_request_combo_groups');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_combo_group_options', function (Blueprint $table) {
            $table->dropForeign('percg_percgo');
        });
    }
}
