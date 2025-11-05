<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToWarehouseImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->string('department');
            $table->string('employee_phone');
            $table->string('employee_email');
            $table->string('code')->unique();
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
        Schema::table('warehouse_import_requests', function (Blueprint $table) {
            $table->dropColumn('department');
            $table->dropColumn('employee_phone');
            $table->dropColumn('employee_email');
            $table->dropColumn('code');
        });
    }
}
