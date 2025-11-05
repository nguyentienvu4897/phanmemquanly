<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportV4 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->unsignedBigInteger('product_import_request_id')->nullable();
            $table->unsignedBigInteger('warehouse_id')->nullable()->change();
            $table->unsignedBigInteger('warehouse_import_id')->nullable()->change();
            $table->tinyInteger('is_import_direct')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('product_import_request_id');
            $table->dropColumn('is_import_direct');
        });
    }
}
