<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBillPaymentAuthorization extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_payment_authorizations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('bill_payment_request_id');
            $table->string('receiver');
            $table->integer('account_has');
            $table->integer('account_dept');
            $table->date('date_accounting')->nullable();
            $table->integer('status');
            $table->integer('company_id')->nullable();
            $table->integer('department_id')->nullable();
            $table->integer('part_id')->nullable();
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('bill_payment_authorizations');
    }
}
