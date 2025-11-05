<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyBankInEmployees extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['province']);
            $table->renameColumn('province', 'bank_province');
            $table->renameColumn('branch', 'bank_branch');
            $table->foreign('bank_province')->references('id')->on('provinces');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->renameColumn('bank_province', 'province');
            $table->renameColumn('bank_branch', 'branch');
            $table->dropForeign(['bank_province']);
            $table->foreign('province')->references('id')->on('provinces');
        });
    }
}
