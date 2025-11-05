<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableBuyContract2V2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('buy_contract2', function (Blueprint $table) {
            $table->string('supplier_name')->nullable()->change();
            $table->string('supplier_address')->nullable()->change();
            $table->string('supplier_mobile')->nullable()->change();
            $table->integer('supplier_type')->nullable()->change();
            $table->string('currency')->nullable()->change();
            $table->string('lang')->nullable()->change();
            $table->longText('template')->nullable()->change();
            $table->float('total_product_cost', 16, 2)->nullable()->change();
            $table->float('sum_cost', 16, 2)->nullable()->change();
            $table->float('payed_cost', 16, 2)->nullable()->change();
            $table->string('company_name')->nullable()->change();
            $table->string('company_phone')->nullable()->change();
            $table->string('company_address')->nullable()->change();
            $table->string('company_tax_code')->nullable()->change();
            $table->string('swift_code')->nullable()->change();
            $table->string('bic_code')->nullable()->change();
            $table->string('iban')->nullable()->change();
            $table->string('bank_address')->nullable()->change();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('buy_contract2', function (Blueprint $table) {
        //     //
        // });
    }
}
