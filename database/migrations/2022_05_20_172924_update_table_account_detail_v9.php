<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAccountDetailV9 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->index(['invoiceable_id']);
            $table->index(['invoiceable_type']);
            $table->index(['billable_id']);
            $table->index(['billable_type']);
            $table->index(['contractable_id']);
            $table->index(['contractable_type']);
            $table->index('account_id');
            $table->index('work_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('account_details', function (Blueprint $table) {
            $table->dropIndex(['invoiceable_id']);
            $table->dropIndex(['invoiceable_type']);
            $table->dropIndex(['billable_id']);
            $table->dropIndex(['billable_type']);
            $table->dropIndex(['contractable_id']);
            $table->dropIndex(['contractable_type']);
            $table->dropIndex(['account_id']);
            $table->dropIndex(['work_id']);
        });
    }
}
