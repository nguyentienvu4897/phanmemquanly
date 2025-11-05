<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableServiceContractAnnex extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_annexes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->bigInteger('service_contract_id');
            $table->bigInteger('template_id');
            $table->bigInteger('template');
            $table->float('total_decrease', 16, 2);
            $table->integer('status');
            $table->bigInteger('approver_id');
            $table->timestamp('approved_time')->nullable();
            $table->text('comment')->nullable();
            $table->bigInteger('approver_role_id');
            $table->string('approver_role');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->float('contract_value_before_annex', 16, 2)->nullable();
            $table->float('vat_percent', 5, 2)->nullable();
            $table->float('vat_cost', 16, 2)->nullable();
            $table->float('total_decrease_after_vat', 16, 2)->nullable();
            $table->float('contract_value_after_annex', 16, 2)->nullable();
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
        Schema::dropIfExists('service_contract_annexes');
    }
}
