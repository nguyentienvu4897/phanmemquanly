<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableInvoiceCost2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoice_cost2', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice2_id');
            $table->bigInteger('cost_id');
            $table->string('name');
            $table->float('root_value', 16, 2);
            $table->float('discount_value', 16, 2);
            $table->float('value', 16, 2);
            $table->dateTime('release_date')->nullable();
            $table->text('attachment')->nullable();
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
        Schema::dropIfExists('invoice_cost2');
    }
}
