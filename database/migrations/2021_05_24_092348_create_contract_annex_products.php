<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractAnnexProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_annex_products', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('contract_annexes');

			$table->unsignedBigInteger('contract_product_id');
            $table->foreign('contract_product_id')->references('id')->on('contract_products');

			$table->unsignedBigInteger('product_id');
            $table->foreign('product_id')->references('id')->on('products');

			$table->string('product_name');
			$table->string('code');

			$table->decimal('price', 16, 2);
			$table->decimal('contract_qty', 10, 2);
			$table->decimal('qty', 10, 2);
			$table->decimal('total_decrease', 16, 2);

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
        Schema::dropIfExists('contract_annex_products');
    }
}
