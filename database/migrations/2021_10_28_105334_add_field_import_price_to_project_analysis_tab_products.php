<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldImportPriceToProjectAnalysisTabProducts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('project_analysis_tab_products', function (Blueprint $table) {
            $table->decimal('import_price', 16)->after('price')->default(0);
        });

        Schema::table('project_analysis_group_products', function (Blueprint $table) {
            $table->decimal('import_price', 16)->after('price')->default(0);
        });

        Schema::table('project_contract_tab_products', function (Blueprint $table) {
            $table->decimal('import_price', 16)->after('price')->default(0);
        });

        Schema::table('project_contract_group_products', function (Blueprint $table) {
            $table->decimal('import_price', 16)->after('price')->default(0);
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('project_analysis_tab_products', function (Blueprint $table) {
            $table->dropColumn('import_price');
        });

        Schema::table('project_analysis_group_products', function (Blueprint $table) {
            $table->dropColumn('import_price');
        });

        Schema::table('project_contract_tab_products', function (Blueprint $table) {
            $table->dropColumn('import_price');
        });

        Schema::table('project_contract_group_products', function (Blueprint $table) {
            $table->dropColumn('import_price');
        });
    }
}
