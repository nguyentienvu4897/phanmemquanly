<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldProductImportExportArrangeDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_export_arrange_deliveries', function (Blueprint $table) {
            $table->unsignedBigInteger('request_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_export_arrange_deliveries', function (Blueprint $table) {
            $table->unsignedBigInteger('request_id')->nullable()->change();
        });
    }
}
