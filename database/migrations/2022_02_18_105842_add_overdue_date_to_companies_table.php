<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOverdueDateToCompaniesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->integer('overdue_date_max_customer')->nullable();
            $table->integer('overdue_date_max_agency')->nullable();
            $table->integer('overdue_date_max_service')->nullable();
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
            $table->dropColumn('overdue_date_max_customer');
            $table->dropColumn('overdue_date_max_agency');
            $table->dropColumn('overdue_date_max_service');
        });
    }
}
