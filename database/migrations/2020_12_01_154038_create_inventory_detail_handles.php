<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInventoryDetailHandles extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inventory_detail_handles', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id', 'idh_ippd')->references('id')->on('inventory_product_position_details');

            $table->integer('handle_type')->nullable();
            $table->unsignedBigInteger('inventory_export_id')->nullable();
            $table->foreign('inventory_export_id', 'idh_ie')->references('id')->on('inventory_exports');
            $table->unsignedBigInteger('inventory_import_id')->nullable();
            $table->foreign('inventory_import_id', 'idh_ii')->references('id')->on('inventory_imports');
            $table->unsignedBigInteger('position_transfer_id')->nullable();
            $table->foreign('position_transfer_id', 'idh_pt')->references('id')->on('position_transfers');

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
        Schema::dropIfExists('inventory_detail_handles');
    }
}
