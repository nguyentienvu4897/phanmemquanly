<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToSettlementContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('valid_approver_id')->nullable()->after('approved_comment');
            $table->text('change_valid_approver_note')->nullable()->valid_approver_id;
            $table->dropColumn('receive_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->dropColumn('valid_approver_id');
            $table->dropColumn('change_valid_approver_note');
        });
    }
}
