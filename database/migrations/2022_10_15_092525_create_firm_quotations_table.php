<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFirmQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('firm_quotations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->integer('price_type');
            $table->integer('status');

            $table->unsignedMediumInteger('customer_type');
            $table->unsignedBigInteger('customer_id');
            $table->string('customer_name');
            $table->string('customer_mobile')->nullable();
            $table->string('customer_address')->nullable();
            $table->string('customer_email')->nullable();
            $table->string('gara_name')->nullable();

            $table->unsignedBigInteger('customer_contact_id')->nullable();
            $table->string('customer_contact_name')->nullable();
            $table->string('customer_contact_phone')->nullable();

            $table->unsignedBigInteger('delivery_place_id');
            $table->unsignedBigInteger('delivery_ward');
            $table->string('delivery_place');

            $table->decimal('total_product_cost', 16)->default(0);
            $table->decimal('total_product_vat', 16)->default(0);
            $table->decimal('total_product_after_vat', 16)->default(0);

            $table->decimal('total_revenue_cost', 16)->default(0);
            $table->decimal('total_revenue_vat', 16)->default(0);
            $table->decimal('total_revenue_after_vat', 16)->default(0);

            $table->decimal('total_other_cost', 16)->default(0);
            $table->decimal('total_other_vat', 16)->default(0);
            $table->decimal('total_other_after_vat', 16)->default(0);

            $table->decimal('delivery_cost', 16)->default(0);
            $table->decimal('delivery_vat_percent', 5)->default(0);
            $table->decimal('delivery_vat', 16)->default(0);
            $table->decimal('delivery_after_vat', 16)->default(0);

            $table->decimal('total_cost', 16)->default(0);
            $table->decimal('total_vat', 16)->default(0);
            $table->decimal('total_after_vat', 16)->default(0);

            $table->unsignedBigInteger('approver_id');
            $table->dateTime('approved_time')->nullable();

            $table->text('footer');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('part_id')->nullable();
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
        Schema::dropIfExists('firm_quotations');
    }
}
