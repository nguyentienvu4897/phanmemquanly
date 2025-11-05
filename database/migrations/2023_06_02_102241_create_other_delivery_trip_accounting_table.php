<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOtherDeliveryTripAccountingTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('other_delivery_trip_accounting', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->integer('other_delivery_trip_id');
            $table->integer('supplier_id')->nullable();
            $table->tinyInteger('status');
            $table->decimal('delivery_recipe', 16,2);
            $table->decimal('total_cost_transition', 16,2);
            $table->boolean('delivery_tax_included')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('other_delivery_trip_accounting');
    }
}
