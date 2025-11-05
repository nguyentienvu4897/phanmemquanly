<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProductTransferToProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->unsignedBigInteger('product_transfer_id')->nullable();
            $table->foreign('product_transfer_id')->references('id')->on('product_transfers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropForeign(['product_transfer_id']);
            $table->dropColumn('product_transfer_id');
        });
    }
}
