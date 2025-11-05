<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractCollaboratorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_collaborators', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_contract_id');
            $table->bigInteger('collaborator_employee_id')->nullable();
            $table->string('collaborator_employee_address')->nullable();
            $table->string('collaborator_employee_phone')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('firm_contract_collaborators');
    }
}
