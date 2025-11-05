<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropHandleInInventoryProductPositionDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_product_position_details', function (Blueprint $table) {
            $table->dropColumn('handle_type');
            $table->dropForeign('ippd_ie');
            $table->dropColumn('inventory_export_id');
            $table->dropForeign('ippd_ii');
            $table->dropColumn('inventory_import_id');
            $table->dropForeign('ippd_pt');
            $table->dropColumn('position_transfer_id');
            $table->decimal('handled_qty')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_product_position_details', function (Blueprint $table) {
            $table->integer('handle_type')->nullable();
            $table->unsignedBigInteger('inventory_export_id')->nullable();
            $table->foreign('inventory_export_id', 'ippd_ie')->references('id')->on('inventory_exports');
            $table->unsignedBigInteger('inventory_import_id')->nullable();
            $table->foreign('inventory_import_id', 'ippd_ii')->references('id')->on('inventory_imports');
            $table->unsignedBigInteger('position_transfer_id')->nullable();
            $table->foreign('position_transfer_id', 'ippd_pt')->references('id')->on('position_transfers');
            $table->dropColumn('handled_qty');
        });
    }
}
