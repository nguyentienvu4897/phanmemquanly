<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateServiceAccountingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_accounting_items', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('service_accounting_id');
            $table->unsignedBigInteger('service_accounting_request_item_id');
            $table->unsignedBigInteger('service_id');
            $table->string('service_name');
            $table->string('service_code');
            $table->unsignedBigInteger('service_level_id');
            $table->string('service_level_name');
            $table->decimal('qty', 4)->default(0);
            $table->decimal('price', 16)->default(0);
            $table->decimal('cost_price',16)->nullable();
            $table->decimal('value_discount', 16)->default(0);
            $table->decimal('sale_max_percent', 5)->default(0);
            $table->decimal('coefficient_cost_price', 5)->default(0);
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
        Schema::dropIfExists('service_accounting_items');
    }
}
