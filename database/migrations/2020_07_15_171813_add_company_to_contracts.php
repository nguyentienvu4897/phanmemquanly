<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCompanyToContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('contracts', function (Blueprint $table) {
            $table->string('company_name');
            $table->string('company_phone');
            $table->string('company_address');
            $table->string('company_tax_code');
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
            $table->dropColumn('company_name');
            $table->dropColumn('company_phone');
            $table->dropColumn('company_address');
            $table->dropColumn('company_tax_code');
        });
    }
}
