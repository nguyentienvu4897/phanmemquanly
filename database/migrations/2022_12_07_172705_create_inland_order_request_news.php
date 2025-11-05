<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderRequestNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_request_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->tinyInteger('status');
            $table->tinyInteger('type')->default(1);
            $table->string('note')->nullable();
            $table->bigInteger('inland_order_notification_new_id')->nullable();
            $table->bigInteger('brand_id');
            $table->bigInteger('approver_id');
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approver_comment')->nullable();
            $table->bigInteger('department_approver_id')->nullable();
            $table->dateTime('department_received_time')->nullable();
            $table->dateTime('department_approved_time')->nullable();
            $table->string('department_approver_comment')->nullable();
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->bigInteger('root_order_request_id')->nullable();
            $table->bigInteger('company_id')->nullable();
            $table->bigInteger('department_id')->nullable();
            $table->bigInteger('part_id')->nullable();
            $table->dateTime('summary_date')->nullable();
            $table->dateTime('send_contract_date')->nullable();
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
        Schema::dropIfExists('inland_order_request_news');
    }
}
