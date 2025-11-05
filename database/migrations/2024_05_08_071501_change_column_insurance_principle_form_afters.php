<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeColumnInsurancePrincipleFormAfters extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('insurance_principle_form_afters', function (Blueprint $table) {
            $table->string('weight', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('insurance_principle_form_afters', function (Blueprint $table) {
            $table->decimal('weight', 10, 2)->nullable()->change();
        });
    }
}
