<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateCreateBuyServiceAccountingRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_accounting_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->tinyInteger('type');
            $table->bigInteger('buy_service_contract_id');
            $table->string('buy_service_contract_code');
            $table->bigInteger('supplier_id');
            $table->string('supplier_name')->nullable();
            $table->tinyInteger('has_vat');
            $table->text('note')->nullable();
            $table->text('attachments')->nullable();
            $table->text('summary')->nullable();
            $table->float('vat_percent', 8, 2)->default(0);
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->bigInteger('status');
            $table->string('created_by');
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
        Schema::dropIfExists('buy_service_accounting_requests');
    }
}
