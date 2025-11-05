<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInsurancePrincipleRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('insurance_principle_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('insurance_principle_contract_id')->nullable();
            $table->string('contract_code', 255)->nullable();
            $table->string('code', 255);
            $table->date('contract_signing_date')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->string('account_number', 255)->nullable();
            $table->string('tax_code', 255)->nullable();
            $table->string('account_name', 255)->nullable();
            $table->string('business_address', 255)->nullable();
            $table->string('bank_name', 255)->nullable();
            $table->string('customer_mobile', 255)->nullable();
            $table->bigInteger('bank_province_id')->nullable();
            $table->string('bank_branch', 255)->nullable();
            $table->string('customer_contact_name', 255)->nullable();
            $table->string('customer_contact_phone', 255)->nullable();
            $table->string('customer_contact_email', 255)->nullable();
            $table->string('customer_agent_name', 255)->nullable();
            $table->string('customer_agent_position', 255)->nullable();
            $table->string('note', 255)->nullable();
            $table->bigInteger('company_account_id')->nullable();
            $table->string('lc_number', 255)->nullable();
            $table->string('invoice2_code', 255)->nullable();
            $table->string('buy_contract2_code', 255)->nullable();
            $table->string('waybill_number', 255)->nullable();
            $table->string('package_number', 255)->nullable();
            $table->decimal('weight', 10, 2)->nullable();
            $table->string('product_name', 255)->nullable();
            $table->decimal('insurance_number', 10, 2)->nullable();
            $table->bigInteger('insurance_number_currency_id')->nullable();
            $table->bigInteger('nation_id')->nullable();
            $table->bigInteger('warehouse_id')->nullable();
            $table->bigInteger('start_port_id')->nullable();
            $table->bigInteger('end_port_id')->nullable();
            $table->mediumInteger('convey')->nullable();
            $table->string('packaging_label', 255)->nullable();
            $table->string('queuing_method', 255)->nullable();
            $table->mediumInteger('shipping_method')->nullable();
            $table->string('vehicle_number_name', 255)->nullable();
            $table->date('start_date')->nullable();
            $table->bigInteger('currency_id')->nullable();
            $table->decimal('total_insurance_number', 10, 2)->nullable();
            $table->bigInteger('address_province_id')->nullable();
            $table->date('dealine_date')->nullable();
            $table->mediumInteger('status')->nullable();
            $table->mediumInteger('type')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->timestamp('approved_time')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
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
        Schema::dropIfExists('insurance_principle_requests');
    }
}
