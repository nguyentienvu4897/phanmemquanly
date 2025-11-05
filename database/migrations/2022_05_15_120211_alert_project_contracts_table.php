<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertProjectContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_contracts', function (Blueprint $table) {
            $table->renameColumn('total_other_cost_before_discount', 'total_other_cost');
//            $table->decimal('total_other_cost_value_extra', 15)->after('total_other_cost_before_discount');
            $table->decimal('total_other_cost_value_discount', 15)->after('total_other_cost_value_extra');
            $table->decimal('delivery_cost_after_vat', 15)->after('delivery_vat_cost');

            $table->decimal('total_cost_all', 15)->after('delivery_vat_cost');
            $table->decimal('total_cost_all_after_discount', 15)->after('total_discount_price');

            $table->renameColumn('total_without_vat', 'total_before_vat');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_contracts', function (Blueprint $table) {
            $table->renameColumn('total_other_cost', 'total_other_cost_before_discount');
//            $table->dropColumn('total_other_cost_value_extra');
            $table->dropColumn('total_other_cost_value_discount');
            $table->dropColumn('delivery_cost_after_vat');

            $table->dropColumn('total_cost_all');
            $table->dropColumn('total_cost_all_after_discount');

            $table->renameColumn('total_before_vat', 'total_without_vat');
        });
    }
}
