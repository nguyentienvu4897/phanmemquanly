<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessTargetDepartmentGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business_target_department_groups', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('business_target_company_id')->nullable();
            $table->bigInteger('department_group_id')->nullable();
            $table->string('department_group_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('business_target_department_groups');
    }
}
