<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInWarehouseExportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->decimal('export_prepick_qty', 12, 2)->nullable()->change();
            $table->decimal('export_total_qty', 12, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_export_request_details', function (Blueprint $table) {
            $table->integer('export_prepick_qty')->nullable()->change();
            $table->integer('export_total_qty')->nullable()->change();
        });
    }
}
