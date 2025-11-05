<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableIncomeBills extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bill_income_requests', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->tinyInteger('type_payment')->comment('hình thức thanh toán');
            $table->tinyInteger('type')->comment('loại thu');
            $table->text('reason')->comment('Lý do nộp');
            $table->string('payer')->comment('người nộp');
            $table->integer('created_by')->comment('người lập');
            $table->integer('updated_by')->comment('người chinh sua');
            $table->tinyInteger('type_money_id')->comment('loại tiền');
            $table->text('note')->comment('diễn giải')->nullable();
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
        Schema::dropIfExists('bill_income_requests');
    }
}
