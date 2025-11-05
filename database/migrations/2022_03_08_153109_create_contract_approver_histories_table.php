<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateContractApproverHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('contract_approver_histories', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('contractable_type');
            $table->unsignedBigInteger('contractable_id');
            $table->tinyInteger('type');
            $table->text('note')->nullable();
            $table->integer('receiver_id')->nullable();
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
        Schema::dropIfExists('contract_approver_histories');
    }
}
