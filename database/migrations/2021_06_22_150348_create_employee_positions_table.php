<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeePositionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_positions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
        });
        Schema::table('employee_infos', function (Blueprint $table) {          
            $table->renameColumn('position_id', 'employee_position_id')->change();
            $table->foreign('employee_position_id')->references('id')->on('employee_positions');
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_positions');
        Schema::table('employee_infos', function (Blueprint $table) {  
            $table->dropForeign('employee_infos_employee_position_id_foreign');        
            $table->renameColumn('employee_position_id', 'position_id')->change();
           
        });
    }
}
