<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrImportResultCosts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_import_result_costs', function (Blueprint $table) {
            $table->float('rate_effort', 12, 2)->default(0);
            $table->tinyInteger('type')->default(1);
            $table->tinyInteger('is_completed')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_import_result_costs', function (Blueprint $table) {
            $table->dropColumn('rate_effort');
            $table->dropColumn('type');
            $table->dropColumn('is_completed');
        });
    }
}
