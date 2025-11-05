<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateExcShortageWarehouseImportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('exc_shortage_warehouse_imports', function (Blueprint $table) {
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approve_comment')->nullable();
            $table->bigInteger('approved_by')->nullable();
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
            $table->dropColumn('received_time');
            $table->dropColumn('approved_time');
            $table->dropColumn('approve_comment');
            $table->dropColumn('approved_by');

        });
    }
}
