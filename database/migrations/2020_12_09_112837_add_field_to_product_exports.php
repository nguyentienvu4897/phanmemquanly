<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldToProductExports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn('payer_type');
            $table->decimal('payer_company_amount', 16, 2)->nullable();
            $table->decimal('payer_employee_amount', 16, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_exports', function (Blueprint $table) {
            $table->dropColumn('payer_company_amount');
            $table->dropColumn('payer_employee_amount');
            $table->integer('payer_type')->nullable();
        });
    }
}
