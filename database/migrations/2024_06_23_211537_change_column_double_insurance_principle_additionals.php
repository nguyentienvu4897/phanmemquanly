<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnDoubleInsurancePrincipleAdditionals extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('insurance_principle_additionals', function (Blueprint $table) {
            $table->decimal('insurance_number', 16, 2)->nullable()->change();
            $table->decimal('currency_rate', 16, 2)->nullable()->change();
            $table->decimal('total_insurance_foreign_number', 16, 2)->nullable()->change();
            $table->decimal('total_insurance_country_number', 16, 2)->nullable()->change();
            $table->decimal('insurance_fee', 16, 2)->nullable()->change();
            $table->decimal('insurance_vat_percent', 16, 2)->nullable()->change();
            $table->decimal('insurance_vat_money', 16, 2)->nullable()->change();
            $table->decimal('deductible_level', 16, 2)->nullable()->change();
            $table->decimal('total_insurance_number', 16, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('insurance_principle_additionals', function (Blueprint $table) {
            $table->float('insurance_number', 16, 2)->nullable()->change();
            $table->float('currency_rate', 16, 2)->nullable()->change();
            $table->float('total_insurance_foreign_number', 16, 2)->nullable()->change();
            $table->float('total_insurance_country_number', 16, 2)->nullable()->change();
            $table->float('insurance_fee', 16, 2)->nullable()->change();
            $table->float('insurance_vat_percent', 16, 2)->nullable()->change();
            $table->float('insurance_vat_money', 16, 2)->nullable()->change();
            $table->float('deductible_level', 16, 2)->nullable()->change();
            $table->float('total_insurance_number', 16, 2)->nullable()->change();
        });
    }
}
