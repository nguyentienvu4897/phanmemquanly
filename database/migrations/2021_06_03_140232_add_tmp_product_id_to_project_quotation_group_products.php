<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTmpProductIdToProjectQuotationGroupProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotation_group_products', function (Blueprint $table) {
			$table->string('code')->nullable()->change();
			$table->unsignedBigInteger('product_id')->nullable()->change();
            $table->unsignedBigInteger('tmp_product_id')->nullable();
            $table->foreign('tmp_product_id')->references('id')->on('tmp_products');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotation_group_products', function (Blueprint $table) {
            $table->dropForeign(['tmp_product_id']);
			$table->dropColumn('tmp_product_id');
        });
    }
}
