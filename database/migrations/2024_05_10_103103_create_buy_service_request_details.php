<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyServiceRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->string('cost_id');
            $table->string('cost_name');
            $table->float('qty', 16, 2)->default(0);
            $table->float('price', 16, 2)->default(0);
            $table->float('amount', 16, 2)->default(0);
            $table->float('price_approve', 16, 2)->default(0);
            $table->float('amount_approve', 16, 2)->default(0);
            $table->bigInteger('supplier_id')->nullable();
            $table->string('supplier_code')->nullable();
            $table->string('supplier_name')->nullable();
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
        Schema::dropIfExists('buy_service_request_details');
    }
}
