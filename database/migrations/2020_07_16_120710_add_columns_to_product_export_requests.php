<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToProductExportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->string('department');
            $table->string('employee_phone')->nullable();
            $table->string('employee_email')->nullable();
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
        Schema::table('product_export_requests', function (Blueprint $table) {
            $table->dropColumn('department');
            $table->dropColumn('employee_phone');
            $table->dropColumn('employee_email');
            $table->dropColumn('gara_name');
        });
    }
}
