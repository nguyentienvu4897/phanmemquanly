<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateRegulationTableD24423 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('regulations', function (Blueprint $table) {
            $table->decimal('department_bonus_contract_percent', 5, 2)->default(0)->after('department_support_percent');
            $table->decimal('part_bonus_contract_percent', 5, 2)->default(0)->after('department_bonus_contract_percent');
            $table->decimal('employee_bonus_contract_percent', 5, 2)->default(0)->after('part_bonus_contract_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('regulations', function (Blueprint $table) {
            $table->dropColumn('department_bonus_contract_percent');
            $table->dropColumn('part_bonus_contract_percent');
            $table->dropColumn('employee_bonus_contract_percent');
        });
    }
}
