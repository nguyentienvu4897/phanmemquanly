<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->integer('date_of_entering')->nullable();
            $table->integer('price_type');
            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');

            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_mobile')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('note')->nullable();

            $table->unsignedBigInteger('parent_id')->nullable();
            $table->foreign('parent_id')->references('id')->on('quotations');
            $table->string('path')->nullable();

            $table->decimal('sale_cost', 16, 4)->default(0);
            $table->decimal('sale_invoice', 16, 4)->default(0);
            $table->decimal('total_extra_cost', 16, 4)->default(0);

            $table->integer('extra_cost_type')->nullable();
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
        Schema::dropIfExists('quotations');
    }
}
