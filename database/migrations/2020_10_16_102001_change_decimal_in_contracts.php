<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeDecimalInContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('sale_invoice', 16, 2)->change();
            $table->decimal('total_extra_cost', 16, 2)->change();
            $table->decimal('vat_extra_cost', 16, 2)->change();
            $table->decimal('commission_cost', 16, 2)->change();
            $table->decimal('total_cost', 16, 2)->change();
            $table->decimal('cost_after_sale', 16, 2)->change();
            $table->decimal('cost_after_commission', 16, 2)->change();
            $table->decimal('vat_cost', 16, 2)->change();
            $table->decimal('payed_cost', 16, 2)->change();
            $table->decimal('delivery_cost', 16, 2)->change();
            $table->decimal('cost_before_vat', 16, 2)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            //
        });
    }
}
