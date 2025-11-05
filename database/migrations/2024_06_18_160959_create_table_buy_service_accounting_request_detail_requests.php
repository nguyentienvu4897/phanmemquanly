<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyServiceAccountingRequestDetailRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_accounting_request_detail_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('buy_service_accounting_request_id')->nullable();
            $table->float('qty', 8, 2)->default(0);
            $table->bigInteger('buy_service_request_id')->nullable();
            $table->bigInteger('buy_service_request_detail_id')->nullable();
            $table->bigInteger('buy_service_contract_detail_request_id')->nullable();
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
        Schema::dropIfExists('buy_service_accounting_request_detail_requests');
    }
}
