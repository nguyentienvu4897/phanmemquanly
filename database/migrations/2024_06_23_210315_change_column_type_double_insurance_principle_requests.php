<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnTypeDoubleInsurancePrincipleRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('insurance_principle_requests', function (Blueprint $table) {
            $table->decimal('total_insurance_number', 16, 2)->nullable()->change();
            $table->decimal('insurance_number', 16, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('insurance_principle_requests', function (Blueprint $table) {
            $table->float('total_insurance_number', 16, 2)->nullable()->change();
            $table->float('insurance_number', 16, 2)->nullable()->change();
        });
    }
}
