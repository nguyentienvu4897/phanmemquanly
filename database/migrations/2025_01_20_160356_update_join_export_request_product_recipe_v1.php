<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateJoinExportRequestProductRecipeV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('join_export_request_product_recipes', function (Blueprint $table) {
            $table->bigInteger('base_unit_id')->nullable();
            $table->string('base_unit_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('join_export_request_product_recipes', function (Blueprint $table) {
            //
        });
    }
}
