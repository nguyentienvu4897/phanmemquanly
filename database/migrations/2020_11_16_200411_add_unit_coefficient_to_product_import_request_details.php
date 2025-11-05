<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUnitCoefficientToProductImportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->decimal('unit_coefficient', 12, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->dropColumn('unit_coefficient');
        });
    }
}
