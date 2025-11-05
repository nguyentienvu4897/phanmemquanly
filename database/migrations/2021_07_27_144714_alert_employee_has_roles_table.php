<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlertEmployeeHasRolesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_has_roles', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropPrimary(['role_id', 'employee_id', 'model_type']);

            $table->primary(['role_id', 'employee_id', 'model_type', 'company_id'], 'model_has_roles_role_model_type_primary');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_has_roles', function (Blueprint $table) {
            $table->dropForeign(['company_id']);
            $table->dropPrimary(['role_id', 'employee_id', 'model_type', 'company_id']);

            $table->primary(['role_id', 'employee_id', 'model_type'], 'model_has_roles_role_model_type_primary');
        });
    }
}
