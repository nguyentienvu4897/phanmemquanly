<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingConditions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipping_conditions', function (Blueprint $table) {
            $table->bigIncrements('id');

			$table->string('code')->unique();
			$table->string('name');
			$table->integer('status');

			$table->unsignedBigInteger('created_by');
            $table->foreign('created_by')->references('id')->on('employees');
			$table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('updated_by')->references('id')->on('employees');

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
        Schema::dropIfExists('shipping_conditions');
    }
}
