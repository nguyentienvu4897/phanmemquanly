<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInlandBuyContractNews extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('inland_buy_contract_news', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code');
            $table->dateTime('date');
            $table->bigInteger('supplier_id');
            $table->tinyInteger('supplier_type')->nullable();
            $table->string('supplier_name')->nullable();
            $table->string('supplier_mobile')->nullable();
            $table->bigInteger('deputy_id');
            $table->string('deputy_name')->nullable();
            $table->string('deputy_role')->nullable();
            $table->float('total_product_cost', 16, 2)->default(0);
            $table->float('sum_cost', 16, 2)->default(0);
            $table->float('total_vat_cost', 16, 2)->default(0);
            $table->float('payed_cost', 16, 2)->default(0);
            $table->tinyInteger('status');
            $table->string('note')->nullable();
            $table->string('lang')->nullable();
            $table->text('template')->nullable();
            $table->tinyInteger('type')->default(1);
            $table->bigInteger('parent_id')->nullable();
            $table->string('parent_code')->nullable();
            $table->dateTime('received_time')->nullable();
            $table->text('attachments')->nullable();
            $table->string('comment')->nullable();
            $table->bigInteger('approver_id')->nullable();
            $table->bigInteger('approver_role_id')->nullable();
            $table->string('approver_role')->nullable();
            $table->dateTime('approved_time')->nullable();
            $table->bigInteger('created_by');
            $table->bigInteger('updated_by');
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
        Schema::dropIfExists('inland_buy_contract_news');
    }
}
