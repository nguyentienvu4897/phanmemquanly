<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToInventoryImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->unsignedBigInteger('inventory_detail_id')->nullable();
            $table->foreign('inventory_detail_id')->references('id')->on('inventory_product_position_details');
            $table->text('approver_comment')->nullable();
            $table->integer('status')->nullable();
            $table->integer('object_type')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->foreign('employee_id')->references('id')->on('employees');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreign('company_id')->references('id')->on('companies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_imports', function (Blueprint $table) {
            $table->dropForeign(['approver_id']);
            $table->dropColumn('approver_id');
            $table->dropForeign(['inventory_detail_id']);
            $table->dropColumn('inventory_detail_id');
            $table->dropColumn('approver_comment');
            $table->dropColumn('status');
            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
            $table->dropForeign(['company_id']);
            $table->dropColumn('company_id');
            $table->dropColumn('object_type');
        });
    }
}
