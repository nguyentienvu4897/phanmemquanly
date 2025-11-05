<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductImportRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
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
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('department');
            $table->dropColumn('employee_phone');
            $table->dropColumn('employee_email');
            $table->dropColumn('code');
        });
    }
}
