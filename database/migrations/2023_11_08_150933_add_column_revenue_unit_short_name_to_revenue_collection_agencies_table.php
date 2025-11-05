<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnRevenueUnitShortNameToRevenueCollectionAgenciesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('revenue_collection_agencies', function (Blueprint $table) {
            $table->string('revenue_unit_short_name')->after('revenue_unit_name')->nullable();
            $table->unsignedBigInteger('revenue_unit_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('revenue_collection_agencies', function (Blueprint $table) {
            $table->dropColumn('revenue_unit_short_name');
        });
    }
}
