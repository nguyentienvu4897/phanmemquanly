<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyIdToPrepickTranfer2 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('prepick_transfer2', function (Blueprint $table) {
            $table->unsignedBigInteger('part_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('prepick_transfer2', function (Blueprint $table) {
            $table->dropColumn('part_id')->nullable();
            $table->dropColumn('department_id')->nullable();
            $table->dropColumn('company_id')->nullable();
        });
    }
}
