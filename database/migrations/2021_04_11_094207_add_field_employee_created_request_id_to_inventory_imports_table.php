<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldEmployeeCreatedRequestIdToInventoryImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('employee_created_request_id')->nullable();
            $table->foreign('employee_created_request_id')->references('id')->on('employees');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->foreign('department_id')->references('id')->on('departments');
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
            $table->dropForeign(['employee_created_request_id']);
            $table->dropColumn('employee_created_request_id');
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
        });
    }
}
