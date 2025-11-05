<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyCompanies extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropColumn('account_number');
            $table->dropColumn('account_name');
            $table->dropColumn('bank_name');
            $table->dropColumn('bank_branch');
            $table->string('deputy_name')->change();
            $table->unsignedBigInteger('deputy_role')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->string('account_number')->nullable();
            $table->string('account_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_branch')->nullable();
            $table->string('deputy_name')->nullable()->change();
            $table->unsignedBigInteger('deputy_role')->nullable()->change();
        });
    }
}
