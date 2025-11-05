<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportDetailV5 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->bigInteger('contract_detail2_id')->nullable()->after('order_import_detail_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropColumn('contract_detail2_id');
        });
    }
}
