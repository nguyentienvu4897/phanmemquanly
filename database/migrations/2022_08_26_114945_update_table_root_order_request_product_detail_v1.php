<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductDetailV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->float('request_qty')->default(0);
            $table->renameColumn('root_qty', 'root_request_qty');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_request_product_details', function (Blueprint $table) {
            $table->dropColumn('request_qty');
            $table->renameColumn('root_request_qty', 'root_qty');
        });
    }
}
