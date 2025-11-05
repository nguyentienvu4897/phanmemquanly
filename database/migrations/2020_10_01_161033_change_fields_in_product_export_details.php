<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeFieldsInProductExportDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->decimal('unit_coefficient', 12, 2)->change();
            $table->decimal('export_from_prepick', 12, 2)->change();
            $table->decimal('export_from_stock', 12, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->integer('unit_coefficient')->change();
            $table->integer('export_from_prepick')->change();
            $table->integer('export_from_stock')->change();
        });
    }
}
