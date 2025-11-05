<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTypePriceColumnToCustomDeclarationProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('custom_declaration_products', function (Blueprint $table) {
            $table->decimal('amount_for_tax', 16, 4)->change();
            $table->decimal('amount_import_tax', 16, 4)->change();
            $table->decimal('amount_environment_tax', 16, 4)->change();
            $table->decimal('amount_anti_dumping_duty', 16, 4)->change();
            $table->decimal('amount_after_vat', 16, 4)->change();
            $table->decimal('vat_cost', 16, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('custom_declaration_products', function (Blueprint $table) {
            $table->decimal('amount_for_tax', 16, 2)->change();
            $table->decimal('amount_import_tax', 16, 2)->change();
            $table->decimal('amount_environment_tax', 16, 2)->change();
            $table->decimal('amount_anti_dumping_duty', 16, 2)->change();
            $table->decimal('amount_after_vat', 16, 2)->change();
            $table->decimal('vat_cost', 16, 2)->change();
        });
    }
}
