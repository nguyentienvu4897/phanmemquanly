<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertSupportAccountingProjectAnalysisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_analysis', function (Blueprint $table) {
            $table->unsignedBigInteger('support_accounting_id')->after('project_quotation_id');
        });

        Schema::table('support_accounting', function (Blueprint $table) {
            $table->string('source_of_capital')->nullable()->after('borrow_sell_id');
            $table->decimal('expected_effect_percent', 5)->nullable()->after('source_of_capital');
            $table->decimal('expected_effect', 16)->nullable()->after('expected_effect_percent');
            $table->decimal('extra_profit', 16, 2)->nullable()->after('interest_after_tax')->default(0);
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
            $table->dropColumn('support_accounting_id');
        });

        Schema::table('support_accounting', function (Blueprint $table) {
            $table->dropColumn('source_of_capital');
            $table->dropColumn('expected_effect_percent');
            $table->dropColumn('expected_effect');
            $table->dropColumn('extra_profit');
        });
    }
}
