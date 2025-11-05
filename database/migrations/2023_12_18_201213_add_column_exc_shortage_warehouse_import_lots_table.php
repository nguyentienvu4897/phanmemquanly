<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnExcShortageWarehouseImportLotsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exc_shortage_warehouse_import_lots', function (Blueprint $table) {
            $table->double('price', 16, 2)->nullable();
            $table->string('currency')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exc_shortage_warehouse_import_lots', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('currency');
        });
    }
}
