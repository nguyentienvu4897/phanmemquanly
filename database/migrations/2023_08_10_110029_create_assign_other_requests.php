<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignOtherRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assign_other_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->bigInteger('customer_id');
            $table->string('customer_code');
            $table->string('customer_name');
            $table->string('customer_address')->nullable();
            $table->bigInteger('customer_contact_id')->nullable();
            $table->bigInteger('customer_contact_name')->nullable();
            $table->bigInteger('customer_contact_phones')->nullable();
            $table->bigInteger('firm_contract_id');
            $table->string('firm_contract_code')->nullable();
            $table->dateTime('date_expected');
            $table->string('delivery_place')->nullable();
            $table->string('note')->nullable();
            $table->float('vat_percent', 12, 2)->default(0);
            $table->tinyInteger('status');
            $table->text('total_cost')->nullable();
            $table->bigInteger('department_reception_id');
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
            $table->timestamps();
        });

        Schema::create('assign_other_request_details', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('assign_other_request_id');
            $table->bigInteger('cost_id');
            $table->string('cost_name');
            $table->float('price', 16, 2)->default(0);
            $table->float('value_extra', 16, 2)->default(0);
            $table->float('value_discount', 16, 2)->default(0);
            $table->float('value_after_extra', 16, 2)->default(0);
            $table->float('value_before_vat', 12, 2)->default(0);
            $table->float('vat_percent', 12, 2)->default(0);
            $table->float('vat_cost', 12, 2)->default(0);
            $table->tinyInteger('need')->default(0);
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
        Schema::dropIfExists('assign_other_requests');
        Schema::dropIfExists('assign_other_request_details');
    }
}
