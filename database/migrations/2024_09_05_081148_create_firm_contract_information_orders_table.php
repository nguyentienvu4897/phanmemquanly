<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmContractInformationOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_contract_information_orders', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('firm_contract_id')->nullable();
            $table->tinyInteger('is_patient')->default(0);
            $table->string('patient_name')->nullable();
            $table->tinyInteger('patient_gender')->nullable();
            $table->string('patient_mobile')->nullable();
            $table->string('patient_address')->nullable();
            $table->date('patient_birthday')->nullable();
            $table->date('patient_order_date')->nullable();
            $table->date('patient_delivery_date')->nullable();
            $table->string('job_application_file')->nullable();
            $table->text('medicals')->nullable();
            $table->text('patient_note')->nullable();
            $table->bigInteger('tooth_color_id')->nullable();
            $table->string('color_guide')->nullable();
            $table->bigInteger('tooth_pulp_color_id')->nullable();
            $table->bigInteger('fake_gum_color_id')->nullable();
            $table->string('desired_dental')->nullable();
            $table->bigInteger('color_id')->nullable();
            $table->tinyInteger('open_biting')->nullable();
            $table->text('roars')->nullable();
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
        Schema::dropIfExists('firm_contract_information_orders');
    }
}
