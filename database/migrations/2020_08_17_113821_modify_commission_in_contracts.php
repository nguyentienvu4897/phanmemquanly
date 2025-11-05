<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyCommissionInContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->decimal('part_commission_percent', 4, 2)->default(0)->change();
            $table->decimal('department_commission_percent', 4, 2)->default(0)->change();
            $table->decimal('part_commission', 16, 2)->default(0)->change();
            $table->decimal('department_commission', 16, 2)->default(0)->change();
            $table->decimal('employee_commission', 16, 2)->default(0)->change();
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
            $table->integer('part_commission_percent')->default(0)->change();
            $table->integer('department_commission_percent')->default(0)->change();
        });
    }
}
