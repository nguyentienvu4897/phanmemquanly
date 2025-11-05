<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractProcessPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_process_payments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('firm_contract_id');
            $table->decimal('amount', 16)->nullable()->default(0);
            $table->decimal('percent', 5)->nullable()->default(0);
            $table->string('note')->nullable();
            $table->text('addition_content')->nullable();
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
        Schema::dropIfExists('firm_contract_process_payments');
    }
}
