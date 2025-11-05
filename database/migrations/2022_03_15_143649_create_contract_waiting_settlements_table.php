<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractWaitingSettlementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_waiting_settlements', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('contractable_id');
            $table->string('contractable_type');
            $table->string('contractable_code');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->unsignedBigInteger('product_export_id')->nullable();
            $table->string('product_export_code')->nullable();
            $table->unsignedBigInteger('product_export_request_id')->nullable();
            $table->string('product_export_request_code')->nullable();
            $table->dateTime('valid_date');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('part_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->unsignedBigInteger('product_export_id')->nullable()->after('contractable_type');
            $table->string('product_export_code')->nullable()->after('product_export_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('contract_waiting_settlements');
        Schema::table('settlement_contracts', function (Blueprint $table) {
            $table->dropColumn('product_export_id');
            $table->dropColumn('product_export_code');
        });
    }
}
