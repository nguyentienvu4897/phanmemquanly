<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableCustomerDeptV8 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->dropColumn('product_import_id');
            $table->dropColumn('product_export_id');
            $table->integer('currency_id');
            $table->float('exchange_rate', 16, 2)->comment('ty gia');
            $table->float('dept_value_exchange', 16, 2)->comment('nợ quy đổi');
            $table->tinyInteger('type_dept')->comment('1 nợ, 2 có');
            $table->integer('contract_id')->comment('hợp đồng')->nullable();
            $table->integer('account_ref_id')->comment('tai khoan doi ung');
            $table->integer('customer_id')->nullable()->change();
            $table->dropColumn('code');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customer_depts', function (Blueprint $table) {
            $table->integer('product_import_id');
            $table->integer('product_export_id');
            $table->dropColumn('currency_id');
            $table->dropColumn('exchange_rate');
            $table->dropColumn('dept_value_exchange');
            $table->dropColumn('type_dept');
            $table->dropColumn('contract_id');
            $table->dropColumn('account_ref_id');
            $table->string('code');
        });
    }
}
