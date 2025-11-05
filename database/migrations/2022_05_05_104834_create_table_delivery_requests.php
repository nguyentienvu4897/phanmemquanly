<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableDeliveryRequests extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('delivery_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->bigInteger('contractable_id');
            $table->string('contractable_type');
            $table->bigInteger('objectable_id');
            $table->string('objectable_type');
            $table->bigInteger('customer_id');
            $table->string('customer_contact_name');
            $table->string('customer_contact_phone')->nullable();
            $table->string('delivery_place')->nullable();
            $table->dateTime('delivery_date')->nullable();
            $table->text('note')->nullable();
            $table->integer('sum_box')->nullable();
            $table->string('carry_method')->nullable();
            $table->string('carry_place')->nullable();
            $table->dateTime('carry_date')->nullable();
            $table->integer('status');
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('approved_by')->nullable();
            $table->bigInteger('approved_date')->nullable();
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
        Schema::dropIfExists('delivery_requests');
    }
}
