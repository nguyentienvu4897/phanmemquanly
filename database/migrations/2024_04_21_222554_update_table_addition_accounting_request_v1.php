<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAdditionAccountingRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('addition_accounting_requests', function (Blueprint $table) {
            $table->bigInteger('employee_id')->nullable();
            $table->string('employee_code')->nullable();
            $table->string('employee_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('addition_accounting_requests', function (Blueprint $table) {
            $table->dropColumn('employee_id');
            $table->dropColumn('employee_code');
            $table->dropColumn('employee_name');
        });
    }
}
