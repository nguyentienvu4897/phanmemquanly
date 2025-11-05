<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateWrServiceContractV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->bigInteger('template_id')->nullable();
            $table->text('template')->nullable();
            $table->string('company_account_number');
            $table->bigInteger('approver_id');
            $table->bigInteger('customer_id')->after('status');
            $table->string('note')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wr_service_contracts', function (Blueprint $table) {
            $table->dropColumn('template_id');
            $table->dropColumn('template');
            $table->dropColumn('company_account_number');
            $table->dropColumn('approver_id');
            $table->dropColumn('customer_id');
        });
    }
}
