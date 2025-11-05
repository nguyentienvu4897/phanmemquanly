<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropForeign(['request_id']);
            $table->renameColumn('request_id', 'warehouse_import_request_id');
            $table->foreign('warehouse_import_request_id')->references('id')->on('warehouse_import_requests');
            $table->string('code')->unique();
            $table->string('department');
            $table->string('employee_phone');
            $table->string('employee_email');
            $table->dateTime('approved_time')->nullable()->change();
            $table->string('note')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->renameColumn('warehouse_import_request_id', 'request_id');
            $table->dropColumn('code');
            $table->dropColumn('department');
            $table->dropColumn('employee_phone');
            $table->dropColumn('employee_email');
        });
    }
}
