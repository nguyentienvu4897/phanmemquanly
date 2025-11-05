<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToSupportAccountingDepartmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->unsignedBigInteger('regulation_id')->nullable()->after('diff_department_lead_amount')->comment('id của quy chế được áp dụng');
            $table->unsignedSmallInteger('month_type')->nullable()->default(1)->after('regulation_id')->comment('1: Theo doanh số xuất hàng đã đặt cọc, 2: Theo thực thu đủ tiền');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting_departments', function (Blueprint $table) {
            $table->dropColumn('regulation_id');
            $table->dropColumn('month_type');
        });
    }
}
