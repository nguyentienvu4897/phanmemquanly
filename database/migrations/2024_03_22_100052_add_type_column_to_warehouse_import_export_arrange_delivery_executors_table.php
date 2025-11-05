<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeColumnToWarehouseImportExportArrangeDeliveryExecutorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('warehouse_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->unsignedBigInteger('type')->after('id')->nullable();
            $table->text('type_name')->after('type')->nullable();
        });
        Schema::table('product_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->unsignedBigInteger('type')->after('id')->nullable();
            $table->text('type_name')->after('type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('warehouse_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('type_name');
        });
        Schema::table('product_import_export_arrange_delivery_executors', function (Blueprint $table) {
            $table->dropColumn('type');
            $table->dropColumn('type_name');
        });
    }
}
