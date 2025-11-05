<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToPositionInventories extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('position_inventories', function (Blueprint $table) {
            $table->text('comment')->nullable();
            $table->text('attachments')->nullable();
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->text('approver_comment')->nullable();
            $table->text('result_attachments')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('position_inventories', function (Blueprint $table) {
            $table->dropColumn('comment');
            $table->dropColumn('attachments');
            $table->dropForeign(['approver_id']);
            $table->dropColumn('approver_id');
            $table->dropColumn('approver_comment');
            $table->dropColumn('result_attachments');
        });
    }
}
