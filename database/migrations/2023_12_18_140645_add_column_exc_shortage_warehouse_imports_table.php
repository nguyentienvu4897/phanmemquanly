<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnExcShortageWarehouseImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exc_shortage_warehouse_imports', function (Blueprint $table) {
            $table->bigInteger('invoice2_id')->nullable();
            $table->string('invoice2_code')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('exc_shortage_warehouse_imports', function (Blueprint $table) {
            $table->dropColumn('invoice2_id');
            $table->dropColumn('invoice2_code');
        });
    }
}
