<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductExportDetailsV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_export_details', function (Blueprint $table) {
            $table->unsignedBigInteger('lot_id')->nullable()->change();
            $table->unsignedBigInteger('product_export_request_detail_id')->nullable();
            $table->float('qty', 12, 2)->after('lot_id')->default(0);
            $table->float('request_qty', 12, 2)->after('qty')->default(0);
            $table->float('export_qty', 12, 2)->after('request_qty')->default(0);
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
            $table->dropColumn('product_export_request_detail_id');
            $table->dropColumn('qty');
            $table->dropColumn('request_qty');
            $table->dropColumn('export_qty');
        });
    }
}
