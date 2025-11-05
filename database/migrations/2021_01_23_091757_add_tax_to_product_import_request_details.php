<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTaxToProductImportRequestDetails extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->boolean('need_environment_tax')->default(0);
            $table->decimal('environment_tax', 16, 2)->nullable();
            $table->decimal('environment_tax_coefficient', 10, 2)->nullable();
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
        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->dropColumn('need_environment_tax');
            $table->dropColumn('environment_tax');
            $table->dropColumn('environment_tax_coefficient');
            $table->dropColumn('vat_cost');
        });
    }
}
