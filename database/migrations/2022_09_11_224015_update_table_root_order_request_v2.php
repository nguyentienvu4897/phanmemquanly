<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_requests', function (Blueprint $table) {
            $table->bigInteger('manufacture_id')->nullable();
            $table->bigInteger('send_company_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('root_order_requests', function (Blueprint $table) {
            $table->dropColumn('manufacture_id');
            $table->dropColumn('send_company_id');
        });
    }
}
