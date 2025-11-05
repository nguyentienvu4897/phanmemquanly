<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code');
            $table->integer('price_type');

            $table->unsignedBigInteger('quotation_id');
            $table->foreign('quotation_id')->references('id')->on('quotations');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');

            $table->string('customer_name');
            $table->integer('customer_type');

            $table->string('identity_card_number');
            $table->date('indentify_card_date')->nullable();
            $table->string('indentify_car_place')->nullable();
            $table->string('representative')->nullable();
            $table->string('task')->nullable();
            $table->string('bank_account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_province_id')->nullable();
//            $table->foreign('bank_province_id')->references('id')->on('provinces');
            $table->string('bank_brand')->nullable();
            $table->string('contact_name')->nullable();
            $table->string('contact_address')->nullable();
            $table->dateTime('lead_time')->nullable();
            $table->dateTime('lead_time_plan')->nullable();
            $table->string('delivery_place')->nullable();

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('contracts');
            $table->string('path')->nullable();

            $table->decimal('sale_cost', 16, 4)->default(0);
            $table->decimal('sale_invoice', 16, 4)->default(0);
            $table->decimal('total_extra_cost', 16, 4)->default(0);

            $table->decimal('vat_extra_cost_percent', 4, 2)->default(0);
            $table->decimal('vat_extra_cost', 16, 4)->default(0);

            $table->decimal('commission_cost_percent', 4, 2)->default(0);
            $table->decimal('commission_cost', 16, 4)->default(0);
            $table->decimal('total_cost', 16, 4)->default(0);
            $table->decimal('cost_after_sale', 16, 4)->default(0);
            $table->decimal('cost_after_commission', 16, 4)->default(0);

            $table->decimal('vat_percent', 4, 2)->default(0);
            $table->decimal('vat_cost', 16, 4)->default(0);
            $table->decimal('payed_cost', 16, 4)->default(0);

            $table->unsignedBigInteger('approver_id')->nullable();
            $table->foreign('approver_id')->references('id')->on('employees');

            $table->dateTime('approved_date')->nullable();

            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->foreign('created_by')->references('id')->on('employees');
            $table->foreign('updated_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contracts');
    }
}
