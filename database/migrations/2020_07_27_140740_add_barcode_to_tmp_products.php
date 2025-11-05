<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBarcodeToTmpProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->unsignedBigInteger('barcode_id')->nullable();
            $table->foreign('barcode_id')->references('id')->on('barcodes');
            $table->renameColumn('barcode', 'old_barcode');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tmp_products', function (Blueprint $table) {
            $table->dropForeign(['barcode_id']);
            $table->dropColumn('barcode_id');
            $table->renameColumn('old_barcode', 'barcode');
        });
    }
}
