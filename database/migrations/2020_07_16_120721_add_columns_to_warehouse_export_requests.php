<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToWarehouseExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->string('department')->nullable();
            $table->string('employee_phone')->nullable();
            $table->string('employee_email')->nullable();
            $table->string('note')->nullable();
            $table->string('gara_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_requests', function (Blueprint $table) {
            $table->dropColumn('department');
            $table->dropColumn('employee_phone');
            $table->dropColumn('employee_email');
            $table->dropColumn('note');
            $table->dropColumn('gara_name');
        });
    }
}
