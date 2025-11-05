<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnCoefficientToProductCompanyCoefficientsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_company_coefficients', function (Blueprint $table) {
            $table->decimal('coefficient', 10, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_company_coefficients', function (Blueprint $table) {
            $table->dropColumn('coefficient');
        });
    }
}
