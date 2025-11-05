<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyContractAnnex2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_annex2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('buy_contract2_id');
            $table->string('code');
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approved_date')->nullable();
            $table->float('total_decrease')->default(0);
            $table->float('contract_value_before_annex')->default(0);
            $table->float('contract_value_after_annex')->default(0);
            $table->integer('status');
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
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
        Schema::dropIfExists('buy_contract_annex2');
    }
}
