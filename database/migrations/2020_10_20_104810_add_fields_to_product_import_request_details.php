<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProductImportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->decimal('imported_qty', 12, 2)->default(0);
            $table->decimal('returned_qty', 12, 2)->default(0);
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
            $table->dropColumn('imported_qty');
            $table->dropColumn('returned_qty');
        });
    }
}
