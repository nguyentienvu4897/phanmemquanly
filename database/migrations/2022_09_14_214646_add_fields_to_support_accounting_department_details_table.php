<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToSupportAccountingDepartmentDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('support_accounting_department_details', function (Blueprint $table) {
            $table->decimal('profit_after_regulation_percent', 5)->comment('% tỷ lệ chia lợi nhuận sau quy chế');
            $table->decimal('profit_after_regulation_amount', 16)->comment('Lợi nhuận sau quy chế');
        });

        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->decimal('month_percent', 5)->after('commission_sale')->comment('% hoa hồng nhân viên theo tháng');
            $table->decimal('month_amount', 16)->after('month_percent')->comment('Hoa hồng nhân viên theo tháng');
            $table->decimal('after_commission_percent', 5)->after('month_amount')->comment('% hoa hồng nhân viên theo quý');
            $table->decimal('after_commission_amount', 16)->after('after_commission_percent')->comment('Hoa hồng nhân viên theo quý');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('support_accounting_department_details', function (Blueprint $table) {
            $table->dropColumn('profit_after_regulation_percent');
            $table->dropColumn('profit_after_regulation_amount');
        });

        Schema::table('support_accounting_employees', function (Blueprint $table) {
            $table->dropColumn('month_percent');
            $table->dropColumn('month_amount');
            $table->dropColumn('after_commission_percent');
            $table->dropColumn('after_commission_amount');
        });
    }
}
