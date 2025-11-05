<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableBuyServiceRequestV1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buy_service_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->string('note');
            $table->text('attachments');
            $table->text('summary')->nullable();
            $table->tinyInteger('status')->default(0);
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->bigInteger('approver_id')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->bigInteger('company_id');
            $table->bigInteger('department_id');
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
        Schema::dropIfExists('buy_service_requests');
    }
}
