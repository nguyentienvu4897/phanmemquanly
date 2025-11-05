<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnDeclareDebtSupplierBeginningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->string('contractable_employee_name')->nullable();
            $table->string('contractable_employee_code')->nullable();
            $table->bigInteger('contractable_employee_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('declare_debt_supplier_beginnings', function (Blueprint $table) {
            $table->dropColumn('contractable_employee_name');
            $table->dropColumn('contractable_employee_code');
            $table->dropColumn('contractable_employee_id');
        });
    }
}
