<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNeedEnvironmentTaxToOrderImportRequestProductDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->boolean('need_environment_tax')->default(0);
            $table->decimal('environment_tax', 16, 2)->nullable();
            $table->decimal('environment_tax_coefficient', 8, 2)->default(1);
            $table->decimal('vat_cost', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->dropColumn('need_environment_tax');
            $table->dropColumn('environment_tax');
            $table->dropColumn('environment_tax_coefficient');
            $table->dropColumn('vat_cost');
        });
    }
}
