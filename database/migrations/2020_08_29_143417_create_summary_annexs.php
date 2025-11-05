<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSummaryAnnexs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('summary_annexs', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('first_approver_id');
            $table->foreign('first_approver_id')->references('id')->on('employees');

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');

            $table->unsignedBigInteger('buy_contract_id');
            $table->foreign('buy_contract_id')->references('id')->on('buy_contracts');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('order_summaries');

            $table->dateTime('approved_time')->nullable();
            $table->string('comment')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');

            $table->integer('status');

            $table->string('code')->unique();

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
        Schema::dropIfExists('summary_annexs');
    }
}
