<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommissionsToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->integer('part_commission_percent')->nullable();
            $table->integer('team_commission_percent')->nullable();
            $table->renameColumn('manager_commission', 'department_commission_percent');
            $table->decimal('department_commission', 16, 4)->nullable();
            $table->decimal('part_commission', 16, 4)->nullable();
            $table->decimal('team_commission', 16, 4)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('part_commission_percent');
            $table->dropColumn('team_commission_percent');
            $table->renameColumn('department_commission_percent', 'manager_commission');
            $table->dropColumn('department_commission');
            $table->dropColumn('part_commission');
            $table->dropColumn('team_commission');
        });
    }
}
