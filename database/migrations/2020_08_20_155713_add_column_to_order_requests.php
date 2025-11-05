<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToOrderRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('department_approver_id');
            $table->foreign('department_approver_id')->references('id')->on('employees');
            $table->string('note')->nullable();
            $table->string('department_approver_comment')->nullable();
            $table->unsignedBigInteger('brand_id');
            $table->foreign('brand_id')->references('id')->on('brands');
            $table->dropForeign(['manufacture_id']);
            $table->dropColumn('manufacture_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_requests', function (Blueprint $table) {
            $table->dropForeign(['department_approver_id']);
            $table->dropColumn('department_approver_id');
            $table->dropColumn('note');
            $table->dropColumn('department_approver_comment');
            $table->dropForeign(['brand_id']);
            $table->dropColumn('brand_id');
            $table->unsignedBigInteger('manufacture_id');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');
        });
    }
}
