<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableWrContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('wr_service_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('wr_service_quotation_id');
            $table->bigInteger('wr_information_id');
            $table->bigInteger('warranty_repair_request_id');
            $table->bigInteger('warranty_repair_handle_request_id');
            $table->string('code');
            $table->integer('status');
            $table->bigInteger('customer_contact_id');
            $table->string('customer_address');
            $table->string('customer_contact_name');
            $table->string('customer_mobile');
            $table->string('customer_name');
            $table->string('customer_type');
            $table->string('customer_tax')->nullable();
            $table->string('customer_identity_card_number')->nullable();
            $table->string('customer_grant_date')->nullable();
            $table->string('customer_grant_location')->nullable();

            $table->string('customer_deputy_id')->nullable();
            $table->string('customer_deputy_name')->nullable();
            $table->string('customer_deputy_role')->nullable();
            $table->integer('guarantee_date')->nullable();

            $table->string('customer_account_number')->nullable();
            $table->string('customer_account_name')->nullable();
            $table->string('customer_bank_name')->nullable();
            $table->string('customer_bank_province')->nullable();
            $table->string('customer_bank_branch')->nullable();

            $table->string('receiver_name')->nullable();
            $table->string('receiver_address')->nullable();
            $table->string('receiver_mobile')->nullable();

            $table->string('note');

            $table->float('vat_percent')->default(0);
            $table->float('vat_cost', 16, 2)->default(0);
            $table->float('total_before_vat', 16, 2)->default(0);
            $table->float('total_after_vat', 16, 2)->default(0);

            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');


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
        Schema::dropIfExists('wr_service_contracts');
    }
}
