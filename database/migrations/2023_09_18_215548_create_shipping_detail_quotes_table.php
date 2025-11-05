<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateShippingDetailQuotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('shipping_detail_quotes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('shipping_quote_id');
            $table->integer('type_id');
            $table->string('name');
            $table->string('unit_name');
            $table->bigInteger('unit_id');
            $table->integer('quantity');
            $table->text('note')->nullable();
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
        Schema::dropIfExists('shipping_detail_quotes');
    }
}
