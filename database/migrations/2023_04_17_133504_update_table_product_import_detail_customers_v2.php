<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportDetailCustomersV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            if (Schema::hasColumn('product_import_detail_customers', 'date_needed')) {
                $table->dropColumn('date_needed');
            }
            if (Schema::hasColumn('product_import_detail_customers', 'request_note')) {
                $table->dropColumn('request_note');
            }
            $table->bigInteger('inland_contract_detail_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            $table->dropColumn('inland_contract_detail_id');
        });
    }
}
