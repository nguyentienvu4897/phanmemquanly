<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceAccountingDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_accounting_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('cost_id');
            $table->string('cost_name');
            $table->float('qty', 8, 2)->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->bigInteger('cost_debt_id')->nullable();
            $table->bigInteger('work_id')->nullable();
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
        Schema::dropIfExists('buy_service_accounting_details');
    }
}
