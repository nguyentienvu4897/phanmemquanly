<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandOrderSummaryNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_order_summary_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code')->unique();
            $table->tinyInteger('status');
            $table->tinyInteger('previous_status')->nullable();
            $table->string('note')->nullable();
            $table->bigInteger('inland_order_notification_new_id');
            $table->bigInteger('brand_id');
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->string('approver_comment')->nullable();
            $table->bigInteger('first_approver_id')->nullable();
            $table->dateTime('first_received_time')->nullable();
            $table->dateTime('first_approved_time')->nullable();
            $table->string('first_approver_comment')->nullable();
            $table->bigInteger('supplier_id')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
            $table->integer('count')->nullable();
            $table->string('base_code')->nullable();
            $table->string('pi_code')->nullable();
            $table->dateTime('pi_date')->nullable();
            $table->string('currency')->nullable();
            $table->bigInteger('manufacture_id')->nullable();
            $table->bigInteger('can_cancel')->default(1);
            $table->tinyInteger('type')->default(1);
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
        Schema::dropIfExists('inland_order_summary_news');
    }
}
