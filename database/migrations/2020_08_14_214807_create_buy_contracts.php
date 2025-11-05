<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyContracts extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_contracts', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();

            $table->unsignedBigInteger('request_id');
            $table->foreign('request_id')->references('id')->on('buy_requests');

            $table->unsignedBigInteger('manufacture_id');
            $table->foreign('manufacture_id')->references('id')->on('manufactures');

            $table->string('manufacture_name');

            $table->unsignedBigInteger('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->string('supplier_name');
            $table->string('supplier_address');
            $table->string('supplier_mobile')->nullable();
            $table->string('supplier_fax')->nullable();
            $table->string('supplier_tax_code')->nullable();
            $table->integer('supplier_type');

            $table->unsignedBigInteger('deputy_id')->nullable();
            $table->foreign('deputy_id')->references('id')->on('supplier_deputies');
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->unsignedBigInteger('approver_role_id');
            $table->foreign('approver_role_id')->references('id')->on('roles');
            $table->string('approver_role');

            $table->string('currency')->default('VNĐ');
            $table->string('note')->nullable();
            $table->string('lang');
            $table->longText('template');

            $table->decimal('total_cost', 16, 4);
            $table->integer('vat_percent');
            $table->decimal('vat_cost', 16, 4);
            $table->decimal('payed_cost', 16, 4);

            $table->integer('status');

            $table->string('comment')->nullable();
            $table->dateTime('approved_time')->nullable();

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
        Schema::dropIfExists('buy_contracts');
    }
}
