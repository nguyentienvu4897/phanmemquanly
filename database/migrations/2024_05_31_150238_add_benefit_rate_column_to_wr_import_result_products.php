<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBenefitRateColumnToWrImportResultProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->decimal('benefit_rate', 8, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_import_result_products', function (Blueprint $table) {
            $table->dropColumn('benefit_rate');
        });
    }
}
