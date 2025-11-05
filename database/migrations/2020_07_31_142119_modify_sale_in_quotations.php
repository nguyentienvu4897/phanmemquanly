<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifySaleInQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quotations', function (Blueprint $table) {
            $table->decimal('sale_cost', 16, 4)->nullable()->change();
            $table->decimal('sale_invoice', 16, 4)->nullable()->change();
            $table->decimal('total_extra_cost', 16, 4)->nullable()->change();
            $table->integer('extra_cost_type')->nullable()->change();
            $table->decimal('vat_extra_cost_percent', 4, 2)->nullable()->change();
            $table->decimal('vat_extra_cost', 16, 4)->nullable()->change();
            $table->decimal('commission_cost_percent', 4, 2)->nullable()->change();
            $table->decimal('commission_cost', 16, 4)->nullable()->change();
            $table->decimal('cost_after_sale', 16, 4)->nullable()->change();
            $table->decimal('cost_after_commission', 16, 4)->nullable()->change();
            $table->decimal('company_gained', 16, 4)->nullable()->change();
            // $table->dropColumn('sale_max_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('quotations', function (Blueprint $table) {
        //     $table->decimal('sale_max_percent', 4, 2)->nullable();
        // });
    }
}
