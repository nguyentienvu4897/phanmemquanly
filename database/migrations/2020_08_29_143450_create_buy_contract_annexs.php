<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyContractAnnexs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contract_annexs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('buy_contract_id');
            $table->foreign('buy_contract_id')->references('id')->on('buy_contracts');

            $table->unsignedBigInteger('summary_annex_id');
            $table->foreign('summary_annex_id')->references('id')->on('summary_annexs');

            $table->longText('term')->nullable();
            $table->integer('status');

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');

            $table->dateTime('approved_time')->nullable();
            $table->string('comment')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('buy_contract_annexs');
    }
}
