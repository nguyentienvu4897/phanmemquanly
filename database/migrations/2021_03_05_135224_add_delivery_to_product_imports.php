<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeliveryToProductImports extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->integer('transition_type')->default(1)->nullable();
            $table->decimal('total_km_expected', 12, 2)->nullable();
            $table->decimal('total_km_actual', 12, 2)->nullable();
            $table->decimal('total_cost_transition', 16, 2)->nullable();
            $table->decimal('delivery_tax', 16, 2)->nullable();
            $table->decimal('payer_company_amount', 16, 2)->nullable();
            $table->decimal('payer_employee_amount', 16, 2)->nullable();
            $table->unsignedBigInteger('payer_employee_id')->nullable();
            $table->foreign('payer_employee_id')->references('id')->on('employees');
            $table->unsignedBigInteger('payer_company_id')->nullable();
            $table->foreign('payer_company_id')->references('id')->on('companies');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('product_imports', function (Blueprint $table) {
            $table->dropColumn('transition_type');
            $table->dropColumn('total_km_expected');
            $table->dropColumn('total_km_actual');
            $table->dropColumn('total_cost_transition');
            $table->dropColumn('delivery_tax');
            $table->dropForeign(['payer_employee_id']);
            $table->dropColumn('payer_employee_id');
            $table->dropForeign(['payer_company_id']);
            $table->dropColumn('payer_company_id');
        });
    }
}
