<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMovingNormRoadTypes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('moving_norm_road_types', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id');
            $table->foreign('parent_id')->references('id')->on('moving_norm_roads');

            $table->unsignedBigInteger('moving_norm_id');
            $table->foreign('moving_norm_id', 'mnrt_mn')->references('id')->on('moving_norms');

            $table->unsignedBigInteger('transport_type_id');
            $table->foreign('transport_type_id', 'mnrt_tt')->references('id')->on('transport_types');

            $table->decimal('hour', 10, 2);
            $table->decimal('ticket_price', 16, 2)->nullable();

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
        Schema::dropIfExists('moving_norm_road_types');
    }
}
