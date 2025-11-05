<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameColFromPrepickStockDetailIdFromPrepickTransfer2Detail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_transfer2_details', function (Blueprint $table) {
            if (Schema::hasColumn('prepick_transfer2_details', 'from_prepick_stock_detail_id')) {
                $table->dropForeign(['from_prepick_stock_detail_id']);
                $table->renameColumn('from_prepick_stock_detail_id','from_prepick_detail_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       
    }
}
