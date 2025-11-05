<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderRequestProductDetail2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_request_product_detail2', function (Blueprint $table) {
            $table->tinyInteger('can_cancel')->default(1)->comment('1: có thể hủy khách hàng, 0: ko thể');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_request_product_detail2', function (Blueprint $table) {
            $table->dropColumn('can_cancel');
        });
    }
}
