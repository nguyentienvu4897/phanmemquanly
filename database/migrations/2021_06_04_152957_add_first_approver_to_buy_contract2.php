<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFirstApproverToBuyContract2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2', function (Blueprint $table) {
            $table->unsignedBigInteger('first_approver_id')->nullable();
            $table->foreign('first_approver_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('buy_contract2', function (Blueprint $table) {
            $table->dropForeign(['first_approver_id']);
			$table->dropColumn('first_approver_id');
        });
    }
}
