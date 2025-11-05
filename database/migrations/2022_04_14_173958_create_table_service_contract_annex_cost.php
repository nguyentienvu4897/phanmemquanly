<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableServiceContractAnnexCost extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_annex_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('service_contract_cost_id');
            $table->bigInteger('cost_id');
            $table->string('name');
            $table->float('contract_price', 16, 2)->default(0);
            $table->tinyInteger('type')->comment('1: chi phí, 2: dịch vụ đính kèm');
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
        Schema::dropIfExists('service_contract_annex_costs');
    }
}
