<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToAdditionAccountingRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('addition_accounting_requests', function (Blueprint $table) {
            $table->unsignedBigInteger('settlement_contract_id')->nullable();
            $table->string('settlement_contract_code')->nullable();
            $table->string('contract_code')->nullable();
            $table->unsignedBigInteger('contract_id')->nullable();
            $table->string('contract_type')->nullable();
            $table->unsignedBigInteger('imp_department_id')->nullable();
            $table->unsignedBigInteger('imp_company_id')->nullable();
            $table->string('contract_link')->nullable();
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
            $table->dropColumn([
                'settlement_contract_id',
                'settlement_contract_code',
                'contract_code',
                'contract_id',
                'contract_type',
                'imp_department_id',
                'imp_company_id',
                'contract_link'
            ]);
        });
    }
}
