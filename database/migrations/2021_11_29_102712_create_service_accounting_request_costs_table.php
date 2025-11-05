<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceAccountingRequestCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_accounting_request_costs', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_accounting_request_id');
            $table->unsignedBigInteger('service_export_request_cost_id');
            $table->unsignedBigInteger('cost_id');
            $table->string('name');
            $table->decimal('price', 16)->default(0);
            $table->decimal('value_discount', 16)->default(0);
            $table->decimal('value_extra', 16)->default(0);
            $table->decimal('total_price', 16)->default(0);
            $table->decimal('sale_max_percent', 5)->default(0)->nullable();
            $table->decimal('coefficient_cost_price', 5)->default(0)->nullable();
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
        Schema::dropIfExists('service_accounting_request_costs');
    }
}
