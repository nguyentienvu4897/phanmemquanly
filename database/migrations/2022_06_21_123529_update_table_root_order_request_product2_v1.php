<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProduct2V1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->tinyInteger('is_root')->default(0);
            $table->tinyInteger('is_split')->default(0);
            $table->float('root_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->dropColumn('is_root');
            $table->dropColumn('is_split');
            $table->dropColumn('root_qty');
        });
    }
}
