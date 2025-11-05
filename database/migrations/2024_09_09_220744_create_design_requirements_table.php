<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDesignRequirementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('design_requirements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->nullable();
            $table->bigInteger('zt_principle_order_id')->nullable();
            $table->string('zt_principle_order_code')->nullable();
            $table->bigInteger('sales_employee_id')->nullable();
            $table->string('sales_employee_name')->nullable();
            $table->bigInteger('sales_employee_ctv_id')->nullable();
            $table->string('sales_employee_ctv_name')->nullable();
            $table->string('docter_name')->nullable();
            $table->string('docter_phone')->nullable();
            $table->string('clinic_name')->nullable();
            $table->string('clinic_address')->nullable();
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
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->tinyInteger('status')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->text('approved_comment')->nullable();
            $table->text('attachments')->nullable();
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
        Schema::dropIfExists('design_requirements');
    }
}
