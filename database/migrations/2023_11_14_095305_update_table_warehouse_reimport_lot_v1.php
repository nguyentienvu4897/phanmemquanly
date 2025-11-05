<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableWarehouseReimportLotV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_reimport_lots', function (Blueprint $table) {
            $table->float('qty', 16, 2)->default(0)->change();
            $table->float('import_qty', 16, 2)->default(0)->change();
        });

        Schema::table('warehouse_reimport_lot_details', function (Blueprint $table) {
            $table->float('qty', 16, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_reimport_lots', function (Blueprint $table) {
        });
    }
}
