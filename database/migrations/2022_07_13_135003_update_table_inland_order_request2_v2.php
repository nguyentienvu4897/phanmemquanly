<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableInlandOrderRequest2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request2', function (Blueprint $table) {
            $table->tinyInteger('can_cancel')->default(1)->comment('1: co the huy dat hang, 0: ko the');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request2', function (Blueprint $table) {
            $table->dropColumn('can_cancel');
        });
    }
}
