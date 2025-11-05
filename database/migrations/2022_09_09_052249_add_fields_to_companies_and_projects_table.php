<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldsToCompaniesAndProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->decimal('minimum_stipulation_effect_contract', 5, 2)->default(0);
        });

        Schema::table('project_quotations', function (Blueprint $table) {
            $table->boolean('has_invoice')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('minimum_stipulation_effect_contract');
        });

        Schema::table('project_quotations', function (Blueprint $table) {
            $table->dropColumn('has_invoice');
        });
    }
}
