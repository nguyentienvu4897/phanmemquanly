<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInsurancePrincipleContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('insurance_principle_contracts', function (Blueprint $table) {
            $table->bigInteger('customer_agent_id')->nullable();
            $table->bigInteger('customer_contact_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('insurance_principle_contracts', function (Blueprint $table) {
            $table->dropColumn('customer_agent_id');
            $table->dropColumn('customer_contact_id');
        });
    }
}
