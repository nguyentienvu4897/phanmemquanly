<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectQuotations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('project_quotations', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('code')->unique();
            $table->integer('date_of_entering')->nullable();
            $table->integer('price_type');

            $table->unsignedBigInteger('customer_id');
            $table->foreign('customer_id')->references('id')->on('customers');
            $table->string('customer_name');
            $table->string('customer_email')->nullable();
            $table->string('customer_mobile')->nullable();
            $table->string('customer_address')->nullable();

            $table->unsignedBigInteger('customer_contact_id')->nullable();
            $table->foreign('customer_contact_id')->references('id')->on('customer_contacts');
            $table->string('customer_contact_name')->nullable();
            $table->string('customer_contact_phone')->nullable();
            $table->integer('customer_type');
            $table->string('identity_card_number')->nullable();
            $table->string('customer_short_name')->nullable();
            $table->string('customer_fax')->nullable();

            $table->unsignedBigInteger('delivery_place_id');
            $table->foreign('delivery_place_id')->references('id')->on('delivery_places');
            $table->unsignedBigInteger('delivery_ward');
            $table->foreign('delivery_ward')->references('id')->on('wards');
            $table->string('delivery_place');
            $table->string('gara_name')->nullable();

            $table->string('note')->nullable();

            $table->decimal('cost_before_vat', 16, 2)->default(0);
            $table->decimal('vat_cost', 16, 2)->default(0);
            $table->decimal('cost_after_vat', 16, 2)->default(0);
            $table->decimal('delivery_cost', 16, 2)->default(0);
            $table->decimal('delivery_vat_percent', 5, 2)->default(0);
            $table->decimal('delivery_vat_cost', 16, 2)->default(0);
            $table->decimal('sum_cost', 16, 2)->default(0);
            $table->decimal('payed_cost', 16, 2)->default(0);

            $table->dateTime('received_time')->nullable();

            $table->unsignedBigInteger('approver_id');
            $table->foreign('approver_id')->references('id')->on('employees');
            $table->dateTime('approved_time')->nullable();

            $table->integer('status');

            $table->integer('count');
            $table->string('header');
            $table->text('footer');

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
        Schema::dropIfExists('project_quotations');
    }
}
