<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBaseQtyToProductExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->decimal('base_exported_qty')->default(0);
            $table->decimal('borrow_returned_qty')->default(0);
            $table->unsignedBigInteger('base_unit_id')->nullable();
            $table->foreign('base_unit_id')->references('id')->on('units');
            $table->string('base_unit_name')->nullable();
            $table->decimal('unit_coefficient', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_request_details', function (Blueprint $table) {
            $table->dropForeign(['base_unit_id']);
            $table->dropColumn('base_unit_id');
            $table->dropColumn('base_exported_qty');
            $table->dropColumn('borrow_returned_qty');
            $table->dropColumn('base_unit_name');
            $table->dropColumn('unit_coefficient');
        });
    }
}
