<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableProductImportCustomersV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_detail_customers', function (Blueprint $table) {
            $table->bigInteger('firm_warranty_confirm_item_id')->nullable();
            $table->bigInteger('firm_warranty_confirm_product_id')->nullable();
            $table->bigInteger('firm_warranty_request_id')->nullable();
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
            $table->dropColumn('firm_warranty_confirm_item_id');
            $table->dropColumn('firm_warranty_confirm_product_id');
            $table->dropColumn('firm_warranty_request_id');
        });
    }
}
