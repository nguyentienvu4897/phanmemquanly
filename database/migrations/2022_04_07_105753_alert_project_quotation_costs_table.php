<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertProjectQuotationCostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_quotation_costs', function (Blueprint $table) {
            $table->renameColumn('value', 'value_after_vat');
            $table->renameColumn('value_before_discount', 'price');
            $table->dropColumn('value_after_discount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_quotation_costs', function (Blueprint $table) {
            $table->renameColumn('value_after_vat', 'value');
            $table->renameColumn('price', 'value_before_discount');
            $table->decimal('value_after_discount', 16)->default(0);
        });
    }
}
