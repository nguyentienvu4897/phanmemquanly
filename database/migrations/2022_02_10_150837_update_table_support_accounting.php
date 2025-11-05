<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableSupportAccounting extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->integer('borrow_sell_id')->nullable()->after('product_export_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting', function (Blueprint $table) {
            $table->dropColumn('borrow_sell_id');
        });
    }
}
