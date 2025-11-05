<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToProjectAnalysisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->string('source_of_capital')->nullable()->after('code');
            $table->decimal('vat_cost_price', 16, 2)->default(0)->comment('Thuế VAT trên giá vốn');
            $table->decimal('cost_price_after_vat', 16, 2)->default(0)->comment('Giá vốn sau thuế');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->dropColumn('source_of_capital');
            $table->dropColumn('vat_cost_price');
            $table->dropColumn('cost_price_after_vat');
        });
    }
}
