<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFieldCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->decimal('work_bond', 16)->nullable();
            $table->decimal('per_discount_service', 16)->nullable();
            $table->decimal('per_discount_prod_service', 16)->nullable();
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
            $table->dropColumn('work_bond');
            $table->dropColumn('per_discount_service');
            $table->dropColumn('per_discount_prod_service');
        });
    }
}
