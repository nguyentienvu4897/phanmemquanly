<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAssignOtherRequest extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_other_requests', function (Blueprint $table) {
            $table->bigInteger('firm_contract_id')->nullable()->change();
            $table->dropColumn('vat_percent');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_other_requests', function (Blueprint $table) {

        });
    }
}
