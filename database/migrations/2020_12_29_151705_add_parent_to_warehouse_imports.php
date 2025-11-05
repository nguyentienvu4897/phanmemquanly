<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentToWarehouseImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_warehouse_import_id')->nullable();
            $table->foreign('parent_warehouse_import_id')->references('id')->on('warehouse_imports');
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
            $table->dropForeign(['parent_warehouse_import_id']);
            $table->dropColumn('parent_warehouse_import_id');
        });
    }
}
