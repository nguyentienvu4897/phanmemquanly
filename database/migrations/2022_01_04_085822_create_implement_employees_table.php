<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateImplementEmployeesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('implement_employees', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('implement_department_id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_code');
            $table->string('employee_name');
            $table->decimal('contribution_rate', 5)->default(0);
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
        Schema::dropIfExists('implement_employees');
    }
}
