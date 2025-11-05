<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductCompanyCoefficients extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_company_coefficients', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->unsignedBigInteger('product_id');
			$table->foreign('product_id')->references('id')->on('products');
			$table->unsignedBigInteger('company_id');
			$table->foreign('company_id')->references('id')->on('companies');

			$table->unique(['product_id', 'company_id']);

			$table->decimal('coefficient', 10, 2);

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
        Schema::dropIfExists('product_company_coefficients');
    }
}
