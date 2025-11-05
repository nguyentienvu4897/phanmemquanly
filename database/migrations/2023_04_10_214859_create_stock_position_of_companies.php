<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockPositionOfCompanies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_position_of_companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('stock_position_id');
            $table->unsignedBigInteger('position_id');
            $table->unsignedBigInteger('product_id');
            $table->float('qty', 16, 2)->default(0);
            $table->unsignedBigInteger('company_id');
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
        Schema::dropIfExists('stock_position_of_companies');
    }
}
