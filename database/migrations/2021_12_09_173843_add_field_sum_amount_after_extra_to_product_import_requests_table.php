<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldSumAmountAfterExtraToProductImportRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->decimal('sum_amount_after_extra', 16)->nullable()->default(0)->comment('Thành tiền sau Doanh số vượt trội');
            $table->decimal('sum_amount_after_extra_vat', 16)->nullable()->default(0)->comment('VAT thành tiền sau Doanh số vượt trội');
            $table->decimal('sum_amount_after_extra_after_vat', 16)->nullable()->default(0)->comment('Thành tiền sau Doanh số vượt trội bao gồm VAT');
        });

        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->decimal('extra_price', 16)->after('price')->nullable()->default(0)->comment('Doanh số vượt trội');
        });

        Schema::table('product_imports', function (Blueprint $table) {
            $table->decimal('sum_amount_after_extra', 16)->nullable()->default(0)->comment('Thành tiền sau Doanh số vượt trội');
            $table->decimal('sum_amount_after_extra_vat', 16)->nullable()->default(0)->comment('VAT thành tiền sau Doanh số vượt trội');
            $table->decimal('sum_amount_after_extra_after_vat', 16)->nullable()->default(0)->comment('Thành tiền sau Doanh số vượt trội bao gồm VAT');
        });

        Schema::table('product_import_details', function (Blueprint $table) {
            $table->decimal('extra_price', 16)->after('import_price')->nullable()->default(0)->comment('Doanh số vượt trội');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_import_requests', function (Blueprint $table) {
            $table->dropColumn('sum_amount_after_extra');
            $table->dropColumn('sum_amount_after_extra_vat');
            $table->dropColumn('sum_amount_after_extra_after_vat');
        });

        Schema::table('product_import_request_details', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });

        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('sum_amount_after_extra');
            $table->dropColumn('sum_amount_after_extra_vat');
            $table->dropColumn('sum_amount_after_extra_after_vat');
        });

        Schema::table('product_import_details', function (Blueprint $table) {
            $table->dropColumn('extra_price');
        });
    }
}
