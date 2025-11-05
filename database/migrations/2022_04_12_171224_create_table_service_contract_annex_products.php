<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableServiceContractAnnexProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('service_contract_annex_products', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('parent_id');
            $table->bigInteger('service_contract_item_product_id');
            $table->bigInteger('product_id');
            $table->string('product_name');
            $table->string('code');
            $table->float('price', 16, 2);
            $table->float('contract_qty', 10, 2);
            $table->float('qty', 10, 2);
            $table->float('total_decrease', 16, 2);
            $table->string('note')->nullable();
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
        Schema::dropIfExists('service_contract_annex_products');
    }
}
