<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateOtherDeliveryTripsTableD300523 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('other_delivery_trips', function (Blueprint $table) {
            $table->decimal('total_km_actual', 10, 2)->nullable();
            $table->decimal('km_additional', 12, 2)->nullable();
            $table->decimal('price_additional', 16, 2)->nullable();
            $table->decimal('diff_cost', 16, 2);
            $table->decimal('company_pay', 16, 2);
            $table->decimal('toll_cost', 16, 2)->nullable();
            $table->string('diff_note')->nullable();
            $table->tinyInteger('is_two_way');
            $table->integer('km_start')->nullable();
            $table->integer('km_finish')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
