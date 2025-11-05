<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionAccountingRequestBusinessCoordinationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition_accounting_request_business_coordinations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->decimal('revenue', 18, 2)->nullable();
            $table->decimal('cost', 18, 2)->nullable();
            $table->decimal('monthly_bonus', 18, 2)->nullable();
            $table->decimal('quarterly_bonus', 18, 2)->nullable();
            $table->decimal('risk_fund_amount', 18, 2)->nullable();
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
        Schema::dropIfExists('addition_accounting_request_business_coordinations');
    }
}
