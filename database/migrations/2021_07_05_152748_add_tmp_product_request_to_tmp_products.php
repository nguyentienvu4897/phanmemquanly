<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTmpProductRequestToTmpProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->unsignedBigInteger('tmp_product_request_id')->nullable();
            $table->foreign('tmp_product_request_id')->references('id')->on('tmp_product_requests');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->dropForeign(['tmp_product_request_id']);
			$table->dropColumn('tmp_product_request_id');
        });
    }
}
