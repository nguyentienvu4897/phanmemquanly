<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateProductImportCutomerDetailsV2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            $table->bigInteger('invoice_detail2_id')->after('contract_detail2_id')->nullable();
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
            $table->dropColumn('invoice_detail2_id');
        });
    }
}
