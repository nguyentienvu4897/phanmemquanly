<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateTableAssignOtherRequestDetail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('assign_other_request_details', function (Blueprint $table) {
            $table->dropColumn('price');
            $table->dropColumn('value_extra');
            $table->dropColumn('value_discount');
            $table->dropColumn('value_after_extra');
            $table->dropColumn('value_before_vat');
            $table->dropColumn('vat_percent');
            $table->dropColumn('vat_cost');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('assign_other_request_details', function (Blueprint $table) {
            //
        });
    }
}
