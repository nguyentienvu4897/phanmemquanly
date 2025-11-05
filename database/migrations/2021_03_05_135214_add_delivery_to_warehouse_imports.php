<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryToWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->integer('transition_type')->default(1)->nullable();
            $table->decimal('total_km_expected', 12, 2)->nullable();
            $table->decimal('total_km_actual', 12, 2)->nullable();
            $table->string('transition_note')->nullable();
            $table->decimal('total_cost_transition', 16, 2)->nullable();
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->unsignedBigInteger('road_id')->nullable();
            $table->foreign('road_id')->references('id')->on('roads');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->dropColumn('transition_type');
            $table->dropColumn('total_km_expected');
            $table->dropColumn('total_km_actual');
            $table->dropColumn('transition_note');
            $table->dropColumn('total_cost_transition');
            $table->dropColumn('delivery_tax');
            $table->dropForeign(['road_id']);
            $table->dropColumn('road_id');
        });
    }
}
