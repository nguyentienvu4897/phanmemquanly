<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableRootOrderRequestProductV6 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('root_order_request_products', function (Blueprint $table) {
            $table->bigInteger('stock_entry_flowable_id')->nullable();
            $table->string('stock_entry_flowable_type')->nullable();
            $table->string('stock_entry_flowable_code')->nullable();
            $table->bigInteger('notification_orderable_id')->nullable()->change();
            $table->string('notification_orderable_type')->nullable()->change();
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
            $table->dropColumn('stock_entry_flowable_id');
            $table->dropColumn('stock_entry_flowable_type');
            $table->dropColumn('stock_entry_flowable_code');
            $table->bigInteger('notification_orderable_id')->change();
            $table->string('notification_orderable_type')->change();
        });
    }
}
