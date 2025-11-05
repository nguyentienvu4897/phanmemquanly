<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldProjectTabIdToBorrowSellRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('project_tab_id')->after('contractable_type')->nullable();
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->unsignedBigInteger('project_tab_id')->after('contractable_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrow_sell_requests', function (Blueprint $table) {
            $table->dropColumn('project_tab_id');
        });

        Schema::table('borrow_sells', function (Blueprint $table) {
            $table->dropColumn('project_tab_id');
        });
    }
}
