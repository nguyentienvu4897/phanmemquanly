<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->float('order_company_request_qty')->after('order_company_qty')->default(0);
            $table->float('root_order_company_request_qty')->after('order_company_request_qty')->default(0);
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
            $table->dropColumn('order_company_request_qty');
            $table->dropColumn('root_order_company_request_qty');
        });
    }
}
