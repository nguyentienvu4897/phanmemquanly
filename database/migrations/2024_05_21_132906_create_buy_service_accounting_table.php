<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_accountings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->bigInteger('buy_service_accounting_request_id');
            $table->string('buy_service_accounting_request_code');
            $table->bigInteger('buy_service_contract_id');
            $table->string('buy_service_contract_code');
            $table->tinyInteger('type');
            $table->tinyInteger('has_vat');
            $table->bigInteger('supplier_id');
            $table->string('supplier_name');
            $table->bigInteger('account_has');
            $table->bigInteger('account_debt');
            $table->text('note')->nullable();
            $table->text('attachments')->nullable();
            $table->text('summary')->nullable();
            $table->float('vat_percent', 8, 2)->default(0);
            $table->tinyInteger('status');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buy_service_accountings');
    }
}
