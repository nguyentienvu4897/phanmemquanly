<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateInlandOrderRequestNewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inland_order_request_news', function (Blueprint $table) {
            $table->string('stock_entry_flowable_type')->nullable();
            $table->string('stock_entry_flowable_code')->nullable();
            $table->bigInteger('stock_entry_flowable_id')->nullable();
            $table->tinyInteger('type_order_import')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inland_order_request_news', function (Blueprint $table) {
            //
        });
    }
}
