<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RenameUsersToEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::rename("users", "employees");
         Schema::table('employees', function (Blueprint $table) {
             $table->string('fullname');
             $table->string('image');
             $table->string('telephone');
             $table->text('description');
             $table->tinyInteger('manager')->nullable();
             $table->bigInteger('department_id')->references('id')->on('departments');
             $table->integer('status');
             $table->bigInteger('created_by')->references('id')->on('employees');
             $table->bigInteger('updated_by')->references('id')->on('employees');
         });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename("employees", "users");
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('fullname');
            $table->dropColumn('image');
            $table->dropColumn('telephone');
            $table->dropColumn('description');
            $table->dropColumn('manager');
            $table->dropColumn('department_id');
            $table->dropColumn('status');
            $table->dropColumn('created_by');
            $table->dropColumn('updated_by');
        });
    }
}
