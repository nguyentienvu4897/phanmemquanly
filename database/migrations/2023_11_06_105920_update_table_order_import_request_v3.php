<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableOrderImportRequestV3 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->float('sum_foreign_cost_not_tax', 16, 2)->default(0);
            $table->float('sum_inland_cost', 16, 2)->default(0);
            $table->unsignedBigInteger('product_arrived_notify2_id')->nullable()->change();
        });

        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->unsignedBigInteger('custom_declaration_product_id')->nullable();
            $table->float('amount_for_tax_tmp', 16, 2)->default(0);
            $table->float('anti_dumping_duty', 16, 2)->default(0);
            $table->float('amount_anti_dumping_duty', 16, 2)->default(0);
            $table->bigInteger('invoice_promotion2_id')->nullable();
            $table->bigInteger('invoice_product_guarantee_id')->nullable();
            $table->float('foreign_cost_not_tax', 16, 2)->default(0);
            $table->float('inland_cost', 16, 2)->default(0);
            $table->float('amount_after_vat', 16, 2)->default(0);
        });

        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->unsignedBigInteger('custom_declaration_product_detail_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('order_import_requests', function (Blueprint $table) {
            $table->dropColumn('sum_foreign_cost_not_tax');
            $table->dropColumn('sum_inland_cost');
        });

        Schema::table('order_import_request_products', function (Blueprint $table) {
            $table->dropColumn('custom_declaration_product_id');
            $table->dropColumn('amount_for_tax_tmp');
            $table->dropColumn('anti_dumping_duty');
            $table->dropColumn('amount_anti_dumping_duty');
            $table->dropColumn('invoice_promotion2_id');
            $table->dropColumn('invoice_product_guarantee_id');
            $table->dropColumn('foreign_cost_not_tax');
            $table->dropColumn('inland_cost');
            $table->dropColumn('amount_after_vat');
        });

        Schema::table('order_import_request_product_details', function (Blueprint $table) {
            $table->dropColumn('custom_declaration_product_detail_id');
        });
    }
}
